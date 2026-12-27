<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeSetFilter\Test\Unit\Model\Layer\Filter;

use ArrayIterator;
use FeWeDev\Base\Variables;
use Infrangible\CatalogAttributeSetFilter\Model\Layer\Filter\AttributeSet;
use Infrangible\Core\Helper\EntityType;
use Infrangible\Core\Helper\Stores;
use Magento\Catalog\Model\Layer;
use Magento\Catalog\Model\Layer\Filter\Item;
use Magento\Catalog\Model\Layer\Filter\Item\DataBuilder;
use Magento\Catalog\Model\Layer\Filter\ItemFactory;
use Magento\Catalog\Model\Layer\State;
use Magento\CatalogSearch\Model\ResourceModel\Fulltext\Collection as ProductCollection;
use Magento\Eav\Model\Entity\Attribute\Set;
use Magento\Eav\Model\Entity\Type;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Set\Collection;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Set\CollectionFactory;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Filter\StripTags;
use Magento\Store\Model\StoreManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionException;

/**
 * Tests the filter with the attribute sets "Bag" (15), "Gear" (11) and "Top" (9), of which "Gear" has no products.
 */
class AttributeSetTest extends TestCase
{
    /** @var array<int, array{string, mixed}> */
    private array $appliedFilters = [];

    /** @var array<int, array{string, mixed}> */
    private array $stateItems = [];

    /**
     * Creates the filter with the configured visibility.
     *
     * @param string $visible
     *
     * @return AttributeSet
     * @throws LocalizedException
     */
    private function createFilter(string $visible): AttributeSet
    {
        $productCollection = $this->createStub(ProductCollection::class);
        $productCollection->method('getFacetedData')->willReturn(
            [9 => ['value' => 9, 'count' => 8], 15 => ['value' => 15, 'count' => 5]]
        );
        $productCollection->method('addFieldToFilter')->willReturnCallback(
            function (string $field, mixed $condition) use ($productCollection): ProductCollection {
                $this->appliedFilters[] = [$field, $condition];

                return $productCollection;
            }
        );

        $state = $this->createStub(State::class);
        $state->method('addFilter')->willReturnCallback(
            function (Item $item) use ($state): State {
                $label = $item->getData('label');
                $this->stateItems[] = [is_string($label) ? $label : '', $item->getData('value')];

                return $state;
            }
        );

        $layer = $this->createStub(Layer::class);
        $layer->method('getProductCollection')->willReturn($productCollection);
        $layer->method('getState')->willReturn($state);

        $itemFactory = $this->createStub(ItemFactory::class);
        $itemFactory->method('create')->willReturnCallback(
            fn(): Item => $this->createItem()
        );

        $storeHelper = $this->createStub(Stores::class);
        $storeHelper->method('getStoreConfig')->willReturn($visible);

        $entityType = $this->createStub(Type::class);
        $entityType->method('getId')->willReturn('4');

        $entityTypeHelper = $this->createStub(EntityType::class);
        $entityTypeHelper->method('getProductEntityType')->willReturn($entityType);

        $attributeSets = [];

        foreach ([['15', '<b>Bag</b>'], ['11', 'Gear'], ['9', 'Top']] as [$id, $name]) {
            $attributeSet = $this->createStub(Set::class);
            $attributeSet->method('getId')->willReturn($id);
            $attributeSet->method('getAttributeSetName')->willReturn($name);
            $attributeSets[] = $attributeSet;
        }

        $attributeSetCollection = $this->createStub(Collection::class);
        $attributeSetCollection->method('getIterator')->willReturn(new ArrayIterator($attributeSets));

        $attributeSetCollectionFactory = $this->createStub(CollectionFactory::class);
        $attributeSetCollectionFactory->method('create')->willReturn($attributeSetCollection);

        $tagFilter = $this->createStub(StripTags::class);
        $tagFilter->method('filter')->willReturnCallback(static fn(string $value): string => strip_tags($value));

        return new AttributeSet(
            $itemFactory,
            $this->createStub(StoreManagerInterface::class),
            $layer,
            new DataBuilder(),
            $storeHelper,
            $entityTypeHelper,
            $attributeSetCollectionFactory,
            $tagFilter,
            new Variables()
        );
    }

    /**
     * Creates an empty item of the filter without its dependencies, which are only needed for links.
     *
     * @return Item
     * @throws ReflectionException
     */
    private function createItem(): object
    {
        return (new ReflectionClass(Item::class))->newInstanceWithoutConstructor();
    }

    /**
     * Returns a request with the value of the filter.
     *
     * @param mixed $value
     *
     * @return RequestInterface
     */
    private function createRequest(mixed $value): RequestInterface
    {
        $request = $this->createStub(RequestInterface::class);
        $request->method('getParam')->willReturn($value);

        return $request;
    }

    /**
     * Returns labels, values and numbers of products of the shown attribute sets.
     *
     * @param AttributeSet $filter
     *
     * @return array<int, array{mixed, mixed, mixed}>
     */
    private function getShownItems(AttributeSet $filter): array
    {
        return array_map(
            static fn(Item $item): array => [
                $item->getData('label'),
                $item->getData('value'),
                $item->getData('count')
            ],
            array_values($filter->getItems())
        );
    }

    /**
     * Attribute sets without products are left out by default.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testShowsAttributeSetsWithProducts(): void
    {
        $filter = $this->createFilter('1')->apply($this->createRequest(null));

        $this->assertSame([['Bag', '15', 5], ['Top', '9', 8]], $this->getShownItems($filter));
        $this->assertSame([], $this->appliedFilters);
    }

    /**
     * All attribute sets are shown if configured.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testShowsAttributeSetsWithoutProducts(): void
    {
        $filter = $this->createFilter('2')->apply($this->createRequest(null));

        $this->assertSame([['Bag', '15', 5], ['Gear', '11', 0], ['Top', '9', 8]], $this->getShownItems($filter));
    }

    /**
     * The hidden filter shows nothing and ignores the value of the request.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testHiddenFilterIsNotApplied(): void
    {
        $filter = $this->createFilter('0')->apply($this->createRequest('9'));

        $this->assertSame([], $this->getShownItems($filter));
        $this->assertSame([], $this->appliedFilters);
        $this->assertSame([], $this->stateItems);
    }

    /**
     * The attribute set of the request limits the products and is shown as applied filter.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testAppliesAttributeSet(): void
    {
        $filter = $this->createFilter('1')->apply($this->createRequest('9'));

        $this->assertSame([['attribute_set_id', 9]], $this->appliedFilters);
        $this->assertSame([['Top', 9]], $this->stateItems);
        $this->assertSame([], $this->getShownItems($filter));
    }

    /**
     * Unknown and malformed values of the request are ignored.
     *
     * @param mixed $value
     *
     * @return void
     * @throws LocalizedException
     * @dataProvider getInvalidValues
     */
    #[DataProvider('getInvalidValues')]
    public function testIgnoresInvalidValue(mixed $value): void
    {
        $filter = $this->createFilter('1')->apply($this->createRequest($value));

        $this->assertSame([], $this->appliedFilters);
        $this->assertSame([], $this->stateItems);
        $this->assertCount(2, $filter->getItems());
    }

    /**
     * Returns values that are no attribute set of products.
     *
     * @return array<string, array{mixed}>
     */
    public static function getInvalidValues(): array
    {
        return ['unknown' => ['99999'], 'text' => ['abc'], 'empty' => [''], 'list' => [['9']], 'negative' => ['-9']];
    }
}
