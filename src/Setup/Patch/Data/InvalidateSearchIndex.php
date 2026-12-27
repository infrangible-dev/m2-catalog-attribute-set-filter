<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogAttributeSetFilter\Setup\Patch\Data;

use Magento\CatalogSearch\Model\Indexer\Fulltext;
use Magento\Framework\Indexer\IndexerRegistry;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Marks the catalog search index as invalid, so that cron rebuilds it with the attribute sets of the products.
 */
class InvalidateSearchIndex implements DataPatchInterface
{
    /**
     * @param IndexerRegistry $indexerRegistry
     */
    public function __construct(protected IndexerRegistry $indexerRegistry)
    {
    }

    /**
     * Invalidates the index.
     *
     * @return $this
     */
    public function apply(): self
    {
        $this->indexerRegistry->get(Fulltext::INDEXER_ID)->invalidate();

        return $this;
    }

    /**
     * Returns no other patches.
     *
     * @return string[]
     */
    public static function getDependencies(): array
    {
        return [];
    }

    /**
     * Returns no earlier names of the patch.
     *
     * @return string[]
     */
    public function getAliases(): array
    {
        return [];
    }
}
