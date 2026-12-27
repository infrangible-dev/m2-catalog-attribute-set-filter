<?php /** @noinspection PhpDeprecationInspection IndexerRegistry::get() returns the deprecated interface */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeSetFilter\Test\Unit\Setup\Patch\Data;

use Infrangible\CatalogAttributeSetFilter\Setup\Patch\Data\InvalidateSearchIndex;
use Magento\Framework\Indexer\IndexerInterface;
use Magento\Framework\Indexer\IndexerRegistry;
use PHPUnit\Framework\TestCase;

/**
 * Tests that the search index is rebuilt after the installation or update.
 */
class InvalidateSearchIndexTest extends TestCase
{
    /**
     * The patch invalidates the catalog search index.
     *
     * @return void
     */
    public function testInvalidatesIndex(): void
    {
        $indexer = $this->createMock(IndexerInterface::class);
        $indexer->expects($this->once())->method('invalidate');

        $indexerRegistry = $this->createMock(IndexerRegistry::class);
        $indexerRegistry->expects($this->once())
            ->method('get')
            ->with('catalogsearch_fulltext')
            ->willReturn($indexer);

        (new InvalidateSearchIndex($indexerRegistry))->apply();
    }
}
