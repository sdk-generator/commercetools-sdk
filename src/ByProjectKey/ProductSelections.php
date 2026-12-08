<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class ProductSelections extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/product-selections [operationId: get.by.projectKey.product-selections] */
    /**
     * Query ProductSelections
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductSelections\Get $query = null): \CommercetoolsSDK\DTOs\Product\SelectionPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/product-selections [operationId: head.by.projectKey.product-selections] */
    /**
     * Check if ProductSelection exists by Query Predicate
     *
     * Checks if one or more ProductSelections exist for the provided query predicate. Returns a `200` status if any ProductSelections match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductSelections\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/product-selections [operationId: post.by.projectKey.product-selections] */
    /**
     * Create ProductSelection
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Product\SelectionDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductSelections\Post $query = null): \CommercetoolsSDK\DTOs\Product\Selection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/product-selections/{ID} [operationId: delete.by.projectKey.product-selections.by.ID] */
    /**
     * Delete ProductSelection by ID
     *
     * Deletion will only succeed if the Product Selection is not assigned to any [Store](ctp:api:type:Store).
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductSelections\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Product\Selection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/product-selections/{ID} [operationId: get.by.projectKey.product-selections.by.ID] */
    /**
     * Get ProductSelection by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductSelections\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Product\Selection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/product-selections/{ID} [operationId: head.by.projectKey.product-selections.by.ID] */
    /**
     * Check if ProductSelection exists by ID
     *
     * Checks if a ProductSelection exists with the provided `id`. Returns a `200` status if the ProductSelection exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections::class)->headByID($identifier);
    }

    /** POST /{projectKey}/product-selections/{ID} [operationId: post.by.projectKey.product-selections.by.ID] */
    /**
     * Update ProductSelection by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\ByID $identifier, \CommercetoolsSDK\DTOs\Product\SelectionUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductSelections\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Product\Selection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections::class)->postByID($identifier, $body, $query);
    }
}
