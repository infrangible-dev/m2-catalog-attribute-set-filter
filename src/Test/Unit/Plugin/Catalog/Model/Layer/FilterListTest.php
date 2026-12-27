<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeSetFilter\Test\Unit\Plugin\Catalog\Model\Layer;

use Infrangible\CatalogAttributeSetFilter\Model\Layer\Filter\AttributeSet;
use Infrangible\CatalogAttributeSetFilter\Model\Layer\Filter\AttributeSetFactory;
use Infrangible\CatalogAttributeSetFilter\Plugin\Catalog\Model\Layer\FilterList;
use Magento\Catalog\Model\Layer;
use Magento\Catalog\Model\Layer\Filter\AbstractFilter;
use Magento\Catalog\Model\Layer\FilterList as Subject;
use PHPUnit\Framework\TestCase;

/**
 * Tests adding the filter to the layered navigation.
 */
class FilterListTest extends TestCase
{
    /**
     * The filter follows the other filters and is the same in every call for a layer, but not for another layer.
     *
     * @return void
     */
    public function testAddsOneFilterPerLayer(): void
    {
        $filter = $this->createStub(AttributeSet::class);
        $otherFilter = $this->createStub(AttributeSet::class);

        $filterFactory = $this->createMock(AttributeSetFactory::class);
        $filterFactory->expects($this->exactly(2))->method('create')->willReturn($filter, $otherFilter);

        $plugin = new FilterList($filterFactory);

        $subject = $this->createStub(Subject::class);
        $layer = $this->createStub(Layer::class);
        $magentoFilter = $this->createStub(AbstractFilter::class);

        $this->assertSame([$magentoFilter, $filter], $plugin->afterGetFilters($subject, [$magentoFilter], $layer));
        $this->assertSame([$magentoFilter, $filter], $plugin->afterGetFilters($subject, [$magentoFilter], $layer));
        $this->assertSame([$otherFilter], $plugin->afterGetFilters($subject, [], $this->createStub(Layer::class)));
    }
}
