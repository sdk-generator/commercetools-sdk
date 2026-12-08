<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class ProductTypes extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/product-types [operationId: get.by.projectKey.product-types] */
    /**
     * Query ProductTypes
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTypes\Get $query = null): \CommercetoolsSDK\DTOs\Product\TypePagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/product-types [operationId: head.by.projectKey.product-types] */
    /**
     * Check if ProductType exists by Query Predicate
     *
     * Checks if one or more ProductTypes exist for the provided query predicate. Returns a `200` status if any ProductTypes match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTypes\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/product-types [operationId: post.by.projectKey.product-types] */
    /**
     * Create ProductType
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Product\TypeDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTypes\Post $query = null): \CommercetoolsSDK\DTOs\Product\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/product-types/{ID} [operationId: delete.by.projectKey.product-types.by.ID] */
    /**
     * Delete ProductType by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTypes\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Product\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/product-types/{ID} [operationId: get.by.projectKey.product-types.by.ID] */
    /**
     * Get ProductType by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTypes\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Product\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/product-types/{ID} [operationId: head.by.projectKey.product-types.by.ID] */
    /**
     * Check if ProductType exists by ID
     *
     * Checks if a ProductType exists with the provided `id`. Returns a `200` status if the ProductType exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes::class)->headByID($identifier);
    }

    /** POST /{projectKey}/product-types/{ID} [operationId: post.by.projectKey.product-types.by.ID] */
    /**
     * Update ProductType by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\ByID $identifier, \CommercetoolsSDK\DTOs\Product\TypeUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTypes\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Product\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes::class)->postByID($identifier, $body, $query);
    }
}
