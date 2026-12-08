<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ProductProjections;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/product-projections/key={key} [operationId: get.by.projectKey.product-projections.key={key}] */
    /**
     * Get ProductProjection by Key
     *
     * Retrieves the [projected](/api/projects/productProjections#projection-dimensions) representation of a [Product](ctp:api:type:Product) by its Key.
     *
     * By default, this endpoint returns the `current` representation of Products where the `published` flag is `true`.
     * If a Product is unpublished (`published=false`), the endpoint returns a [Not Found](/api/errors#404-not-found) error.
     *
     * Required access scopes:
     *
     * - To retrieve the current representation of published Products (published data), the `view_published_products:{projectKey}` scope is required.
     *
     * - To retrieve the staged representation of Products (draft data) or access unpublished Products, the API Client must have the `view_products:{projectKey}` scope.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\ProductProjections\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductProjections\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Product\Projection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductProjections\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/product-projections/key={key} [operationId: head.by.projectKey.product-projections.key={key}] */
    /**
     * Check if ProductProjection exists by Key
     *
     * Checks if the current or staged representation of a Product exists with the provided `key`. Returns a `200` status if the ProductProjection exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\ProductProjections\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductProjections\KeyKey::class)->head($identifier);
    }
}
