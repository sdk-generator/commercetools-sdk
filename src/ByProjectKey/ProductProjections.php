<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class ProductProjections extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/product-projections [operationId: get.by.projectKey.product-projections] */
    /**
     * Query ProductProjections
     *
     * Retrieves the [projected](/api/projects/productProjections#projection-dimensions) representation of [Products](ctp:api:type:Product) by [query predicates](/api/predicates/query).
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
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductProjections\Get $query = null): \CommercetoolsSDK\DTOs\Product\ProjectionPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductProjections::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/product-projections [operationId: head.by.projectKey.product-projections] */
    /**
     * Check if ProductProjection exists by Query Predicate
     *
     * Checks if the current or staged representation of a Product exists for the provided query predicate. Returns a `200` status if any ProductProjections match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductProjections\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductProjections::class)->head($projectKey, $query);
    }

    /** GET /{projectKey}/product-projections/{ID} [operationId: get.by.projectKey.product-projections.by.ID] */
    /**
     * Get ProductProjection by ID
     *
     * Retrieves the [projected](/api/projects/productProjections#projection-dimensions) representation of a [Product](ctp:api:type:Product) by its ID.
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
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductProjections\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductProjections\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Product\Projection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductProjections::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/product-projections/{ID} [operationId: head.by.projectKey.product-projections.by.ID] */
    /**
     * Check if ProductProjection exists by ID
     *
     * Checks if the current or staged representation of a Product exists with the provided `id`. Returns a `200` status if the ProductProjection exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductProjections\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductProjections::class)->headByID($identifier);
    }
}
