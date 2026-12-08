<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ProductProjections\KeyKey;

final class VariantAttributes extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/product-projections/key={key}/variant-attributes [operationId: get.by.projectKey.product-projections.key={key}.variant-attributes] */
    /**
     * Get Variant Attributes
     *
     * Returns a lightweight representation of all Variants for a [Product](ctp:api:type:Product), including only the requested variant-level [Attributes](ctp:api:type:Attribute) and minimal availability data.
     *
     * Designed for building attribute selectors on product detail pages (PDPs) with large numbers of variants.
     * Only available for Projects with [productCatalogModel](ctp:api:type:ProductCatalogModel) set to `Modular`.
     *
     * Product-level Attributes are omitted from the response.
     *
     * Required access scopes:
     *
     * - To retrieve the current representation of published Products (published data), the `view_published_products:{projectKey}` or `view_products:{projectKey}` scope is required.
     * - To retrieve the staged representation of Products (draft data), the API Client must have the `view_products:{projectKey}` scope.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\ProductProjections\KeyKey\VariantAttributes $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductProjections\KeyKey\VariantAttributes\Get $query = null): \CommercetoolsSDK\DTOs\Variant\Attributes
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductProjections\KeyKey\VariantAttributes::class)->get($identifier, $query);
    }
}
