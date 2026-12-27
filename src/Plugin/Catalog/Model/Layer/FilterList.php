<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeSetFilter\Plugin\Catalog\Model\Layer;

use Infrangible\CatalogAttributeSetFilter\Model\Layer\Filter\AttributeSet;
use Infrangible\CatalogAttributeSetFilter\Model\Layer\Filter\AttributeSetFactory;
use Magento\Catalog\Model\Layer;
use Magento\Catalog\Model\Layer\Filter\AbstractFilter;
use Magento\Catalog\Model\Layer\FilterList as Subject;
use WeakMap;

/**
 * Adds the filter of the attribute sets to the filters of the layered navigation.
 */
class FilterList
{
    /** @var WeakMap<Layer, AttributeSet> */
    private WeakMap $filters;

    /**
     * @param AttributeSetFactory $filterFactory
     */
    public function __construct(protected AttributeSetFactory $filterFactory)
    {
        $this->filters = new WeakMap();
    }

    /**
     * Adds the filter, always the same one for a layer: Magento applies and shows the filters in separate calls.
     *
     * @param Subject $subject
     * @param AbstractFilter[] $result
     * @param Layer $layer
     *
     * @return AbstractFilter[]
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetFilters(Subject $subject, array $result, Layer $layer): array
    {
        $this->filters[ $layer ] ??= $this->filterFactory->create(['layer' => $layer]);

        $result[] = $this->filters[ $layer ];

        return $result;
    }
}
