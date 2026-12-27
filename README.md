# Infrangible Catalog Attribute Set Filter

Adds an "Attribute Set" filter to the layered navigation, so that shoppers can narrow category pages and search results
by product type as defined by your attribute sets.

## Behavior

- The filter lists the attribute sets of products in alphabetical order, each with the number of matching products in
  the whole product list.
- Choosing an attribute set limits the product list to its products. The attribute set is shown in the list of applied
  filters and can be removed there.
- The search engine filters and counts the products, like for the filters of Magento. The module adds the attribute set
  of every product to the index "Catalog Search".
- Unknown attribute sets in the URL are ignored.
- Shoppers see the names of the attribute sets as they are entered in the admin.

## Configuration

Stores > Configuration > Infrangible Solutions > Catalog Attribute Set Filter > General, per website and store view:

The setting "Visible" controls the filter:

- "No": the filter is not shown.
- "Filterable (with results)": only attribute sets with matching products are listed (default).
- "Filterable (no results)": all attribute sets are listed, including those without matching products.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-attribute-set-filter
bin/magento module:enable Infrangible_CatalogAttributeSetFilter
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

The filter appears as soon as the index "Catalog Search" is rebuilt. `bin/magento setup:upgrade` marks it as invalid, so
that cron rebuilds it. To rebuild it right away, run `bin/magento indexer:reindex catalogsearch_fulltext`.

## License

Infrangible Catalog Attribute Set Filter is licensed under the MIT License - see the LICENSE file for details.
