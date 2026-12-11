<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

/**
 * The query parameters used for the deprecated [data integration with Product Projection parameters](/api/deprecations-and-removals#product-projection-parameters) in Product Search.
 */
final class SearchProjectionParams extends \SDKGenerator\Runtime\DTO
{
    /**
     * Expands a `value` of type [Reference](ctp:api:type:Reference) in a [ProductProjection](ctp:api:type:ProductProjection).
     * In case the referenced object does not exist, the API returns the non-expanded reference.
     */
    public \TypedArray\StringArray $expand;
    /**
     * Used for [locale-based projection](/api/projects/productProjections#locales).
     */
    public \TypedArray\StringArray $localeProjection;
    /**
     * `id` of an existing [Channel](ctp:api:type:Channel) used for [Product price selection](/api/projects/productProjections#product-price-selection). It can be used only *in conjunction with* the `priceCurrency` parameter.
     */
    public string $priceChannel;
    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $priceCountry;
    /**
     * A currency code compliant with [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) or a [non-standard currency](ctp:api:type:NonStandardCurrency).
     */
    public string $priceCurrency;
    /**
     * `id` of an existing [CustomerGroup](ctp:api:type:CustomerGroup) used for [Product price selection](/api/projects/productProjections#product-price-selection). It can be used only *in conjunction with* the `priceCurrency` parameter.
     */
    public string $priceCustomerGroup;
    /**
     * IDs of existing [CustomerGroups](ctp:api:type:CustomerGroup) used for [Product price selection](/api/projects/productProjections#product-price-selection), when using [multiple Customer Groups](/api/customers-apis-overview#customer-group-assignments). It can be used only *in conjunction with* the `priceCurrency` parameter.
     */
    public \TypedArray\StringArray $priceCustomerGroupAssignments;
    /**
     * Whether to retrieve the [staged](/api/projects/productProjections#current--staged) Product Projection
     */
    public bool $staged;
    /**
     * `key` of an existing [Store](ctp:api:type:Store).
     * If the Store has defined `languages`, `countries`, `distributionChannels`, or `supplyChannels`,
     * they are used for projections based on [locale](/api/projects/productProjections#locales), [price](/api/projects/productProjections#prices),
     * and [inventory](/api/projects/productProjections#inventory-entries).
     *
     * For Projects with active [Product Selections](/api/projects/product-selections), the API does not take the [availability of the Product in the specified Store](/api/project-configuration-apis-overview#products-available-in-store) into account.
     *
     * [Product Tailoring](/api/projects/product-tailoring) modifies the product information returned in API responses. However, you can only specify [query expressions](/api/search-query-language#simple-expressions) for the original Product data, not for tailored data.
     */
    public string $storeProjection;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'expand' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->expand = $list : parent::assignMember($name, $value),
            'localeProjection' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->localeProjection = $list : parent::assignMember($name, $value),
            'priceChannel' => is_string($value) ? $this->priceChannel = $value : parent::assignMember($name, $value),
            'priceCountry' => is_string($value) ? $this->priceCountry = $value : parent::assignMember($name, $value),
            'priceCurrency' => is_string($value) ? $this->priceCurrency = $value : parent::assignMember($name, $value),
            'priceCustomerGroup' => is_string($value) ? $this->priceCustomerGroup = $value : parent::assignMember($name, $value),
            'priceCustomerGroupAssignments' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->priceCustomerGroupAssignments = $list : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'storeProjection' => is_string($value) ? $this->storeProjection = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
