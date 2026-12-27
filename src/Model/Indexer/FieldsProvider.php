<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeSetFilter\Model\Indexer;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Database;
use Magento\AdvancedSearch\Model\Adapter\DataMapper\AdditionalFieldsProviderInterface;

/**
 * Adds the attribute sets of the products to the search index.
 */
class FieldsProvider implements AdditionalFieldsProviderInterface
{
    /**
     * @param Database $databaseHelper
     * @param Variables $variables
     */
    public function __construct(protected Database $databaseHelper, protected Variables $variables)
    {
    }

    /**
     * Returns the attribute set of every product by product ID.
     *
     * @param int[] $productIds
     * @param int $storeId
     *
     * @return array<int, array<string, int>>
     */
    public function getFields(array $productIds, $storeId): array
    {
        $select = $this->databaseHelper->select(
            $this->databaseHelper->getTableName('catalog_product_entity'),
            ['entity_id', 'attribute_set_id']
        );
        $select->where('entity_id IN (?)', $productIds);

        $fields = [];

        foreach ($this->databaseHelper->fetchPairs($select) as $productId => $attributeSetId) {
            $fields[ (int)$productId ] = [FieldProvider::FIELD => $this->variables->intValue($attributeSetId)];
        }

        return $fields;
    }
}
