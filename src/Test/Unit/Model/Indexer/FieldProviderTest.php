<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeSetFilter\Test\Unit\Model\Indexer;

use Infrangible\CatalogAttributeSetFilter\Model\Indexer\FieldProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the field of the search index.
 */
class FieldProviderTest extends TestCase
{
    /**
     * The search engine can only count the values of the field if it is a number.
     *
     * @return void
     */
    public function testFieldIsNumber(): void
    {
        $this->assertSame(['attribute_set' => ['type' => 'integer']], (new FieldProvider())->getFields());
    }

    /**
     * The search requests use the field and the parameter of the filter.
     *
     * @return void
     */
    public function testSearchRequestsUseField(): void
    {
        $requests = (string)file_get_contents(__DIR__ . '/../../../../etc/search_request.xml');

        $field = 'field="' . FieldProvider::FIELD . '"';

        $this->assertSame(2, substr_count($requests, 'name="attribute_set_id_bucket" ' . $field));
        $this->assertSame(2, substr_count($requests, $field . ' value="$attribute_set_id$"'));
    }
}
