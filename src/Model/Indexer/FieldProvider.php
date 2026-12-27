<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeSetFilter\Model\Indexer;

use Magento\Elasticsearch\Model\Adapter\FieldMapper\Product\FieldProviderInterface;

/**
 * Declares the field of the attribute set in the search index as a number, so that the search engine can count its
 * values.
 */
class FieldProvider implements FieldProviderInterface
{
    /**
     * Name of the field, also used in search_request.xml. Not "attribute_set_id": version 1 stored it as text, which
     * the search engine cannot count, so all product lists would fail until the search index is rebuilt.
     */
    public const FIELD = 'attribute_set';

    /**
     * Returns the field with its type.
     *
     * @param array $context
     * @phpstan-param array<string, mixed> $context
     *
     * @return array<string, array{type: string}>
     */
    public function getFields(array $context = []): array
    {
        return [self::FIELD => ['type' => 'integer']];
    }
}
