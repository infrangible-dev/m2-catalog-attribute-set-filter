# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-foundation` 3.0 and `infrangible/m2-core` 5.0.
- The search index has the field `attribute_set` with the ID of the attribute set as a number instead of the text fields
  `attribute_set_id` and `attribute_set_name`. `bin/magento setup:upgrade` marks the index "Catalog Search" as invalid,
  so that cron rebuilds it; until then the filter is hidden, the product lists stay as they are.
- The class `Model\AdvancedSearch\Adapter\DataMapper\AttributeSet` is replaced by `Model\Indexer\FieldsProvider`.

### Fixed

- The numbers of products and the listed attribute sets only considered the products of the current page. They now
  consider the whole product list.
- Unknown attribute sets in the URL showed an empty product list and an applied filter without a name. They are ignored
  now.

### Changed

- The search engine counts the products, like for the filters of Magento.
- The filter is only added in the storefront.

### Added

- Translations into 24 languages and regions.
- Unit tests.
