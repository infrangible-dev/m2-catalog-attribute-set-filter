<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeSetFilter\Model\Layer\Filter;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\EntityType;
use Infrangible\Core\Helper\Stores;
use Magento\Catalog\Model\Layer;
use Magento\Catalog\Model\Layer\Filter\AbstractFilter;
use Magento\Catalog\Model\Layer\Filter\Item\DataBuilder;
use Magento\Catalog\Model\Layer\Filter\ItemFactory;
use Magento\CatalogSearch\Model\ResourceModel\Fulltext\Collection as ProductCollection;
use Magento\Eav\Model\Entity\Attribute\Set;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Set\CollectionFactory;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Data\Collection;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Filter\StripTags;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Filter of the layered navigation with the attribute sets of the products. The search engine filters and counts the
 * products, like for the filters of Magento.
 */
class AttributeSet extends AbstractFilter
{
    /** Name of the filter in the search requests and parameter in the URL */
    public const FILTER = 'attribute_set_id';

    /** Shows the attribute sets with products only */
    private const VISIBLE_WITH_RESULTS = 1;

    /** Shows all attribute sets */
    private const VISIBLE_ALL = 2;

    /**
     * @param ItemFactory $filterItemFactory
     * @param StoreManagerInterface $storeManager
     * @param Layer $layer
     * @param DataBuilder $itemDataBuilder
     * @param Stores $storeHelper
     * @param EntityType $entityTypeHelper
     * @param CollectionFactory $attributeSetCollectionFactory
     * @param StripTags $tagFilter
     * @param Variables $variables
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     *
     * @throws LocalizedException
     */
    public function __construct(
        ItemFactory $filterItemFactory,
        StoreManagerInterface $storeManager,
        Layer $layer,
        DataBuilder $itemDataBuilder,
        protected Stores $storeHelper,
        protected EntityType $entityTypeHelper,
        protected CollectionFactory $attributeSetCollectionFactory,
        protected StripTags $tagFilter,
        protected Variables $variables,
        array $data = []
    ) {
        parent::__construct($filterItemFactory, $storeManager, $layer, $itemDataBuilder, $data);

        $this->setRequestVar(self::FILTER);
    }

    /**
     * Returns the title of the filter.
     *
     * @return string
     */
    public function getName(): string
    {
        return (string)__('Attribute Set');
    }

    /**
     * Limits the products to the attribute set of the request; unknown attribute sets are ignored.
     *
     * @param RequestInterface $request
     *
     * @return $this
     * @throws LocalizedException
     */
    public function apply(RequestInterface $request): self
    {
        if ($this->getVisibility() === 0) {
            $this->setItems([]);

            return $this;
        }

        $value = $request->getParam(self::FILTER);

        if (! is_string($value) || ! ctype_digit($value)) {
            return $this;
        }

        $attributeSetId = (int)$value;
        $attributeSetName = $this->getAttributeSetNames()[ $attributeSetId ] ?? null;

        if ($attributeSetName === null) {
            return $this;
        }

        $this->getLayer()->getProductCollection()->addFieldToFilter(self::FILTER, $attributeSetId);
        $this->getLayer()->getState()->addFilter($this->_createItem($attributeSetName, $attributeSetId));

        $this->setItems([]);

        return $this;
    }

    /**
     * Returns the attribute sets with the numbers of their products in the whole product list.
     *
     * @return array<int, array{label: string, value: string, count: int}>
     * @throws LocalizedException
     */
    protected function _getItemsData(): array
    {
        $productCollection = $this->getLayer()->getProductCollection();

        if (! $productCollection instanceof ProductCollection) {
            return [];
        }

        $facets = $productCollection->getFacetedData(self::FILTER);
        $showAll = $this->getVisibility() === self::VISIBLE_ALL;

        foreach ($this->getAttributeSetNames() as $attributeSetId => $attributeSetName) {
            $count = (int)($facets[ $attributeSetId ][ 'count' ] ?? 0);

            if ($showAll || $count > 0) {
                $this->itemDataBuilder->addItemData($attributeSetName, (string)$attributeSetId, $count);
            }
        }

        return $this->itemDataBuilder->build();
    }

    /**
     * Returns the names of the attribute sets of products by ID, in alphabetical order.
     *
     * @return array<int, string>
     * @throws LocalizedException
     */
    private function getAttributeSetNames(): array
    {
        $entityTypeId = $this->variables->intValue($this->entityTypeHelper->getProductEntityType()?->getId());

        $collection = $this->attributeSetCollectionFactory->create();
        $collection->addFieldToFilter('entity_type_id', (string)$entityTypeId);
        $collection->addOrder('attribute_set_name', Collection::SORT_ORDER_ASC);

        $names = [];

        /** @var Set $attributeSet */
        foreach ($collection as $attributeSet) {
            $names[ $this->variables->intValue($attributeSet->getId()) ] =
                $this->tagFilter->filter((string)$attributeSet->getAttributeSetName());
        }

        return $names;
    }

    /**
     * Returns the configured visibility: 0 (hidden), 1 (attribute sets with products) or 2 (all attribute sets).
     *
     * @return int
     */
    private function getVisibility(): int
    {
        return $this->variables->intValue(
            $this->storeHelper->getStoreConfig(
                'infrangible_catalogattributesetfilter/general/visible',
                self::VISIBLE_WITH_RESULTS
            )
        );
    }
}
