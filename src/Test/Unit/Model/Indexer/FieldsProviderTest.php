<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeSetFilter\Test\Unit\Model\Indexer;

use FeWeDev\Base\Variables;
use Infrangible\CatalogAttributeSetFilter\Model\Indexer\FieldsProvider;
use Infrangible\Core\Helper\Database;
use Magento\Framework\DB\Select;
use PHPUnit\Framework\TestCase;

/**
 * Tests the attribute sets of the products for the search index.
 */
class FieldsProviderTest extends TestCase
{
    /**
     * Every product gets the ID of its attribute set as a number.
     *
     * @return void
     */
    public function testReturnsAttributeSetsByProduct(): void
    {
        $select = $this->createMock(Select::class);
        $select->expects($this->once())->method('where')->with('entity_id IN (?)', [1, 2])->willReturnSelf();

        $databaseHelper = $this->createStub(Database::class);
        $databaseHelper->method('getTableName')->willReturnArgument(0);
        $databaseHelper->method('select')->willReturn($select);
        $databaseHelper->method('fetchPairs')->willReturn([1 => '15', 2 => '9']);

        $this->assertSame(
            [1 => ['attribute_set' => 15], 2 => ['attribute_set' => 9]],
            (new FieldsProvider($databaseHelper, new Variables()))->getFields([1, 2], 1)
        );
    }
}
