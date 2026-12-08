<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class ProductTailoring extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/product-tailoring [operationId: get.by.projectKey.product-tailoring] */
    /**
     * Query ProductTailoring
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTailoring\Get $query = null): \CommercetoolsSDK\DTOs\Product\TailoringPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTailoring::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/product-tailoring [operationId: head.by.projectKey.product-tailoring] */
    /**
     * Check if ProductTailoring exists by Query Predicate
     *
     * Checks if one or more ProductTailorings exist for the provided query predicate. Returns a `200` status if any ProductTailoring match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTailoring\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTailoring::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/product-tailoring [operationId: post.by.projectKey.product-tailoring] */
    /**
     * Create ProductTailoring
     *
     * Generates the [ProductTailoringCreated](ctp:api:type:ProductTailoringCreatedMessage) Message.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Product\TailoringDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTailoring\Post $query = null): \CommercetoolsSDK\DTOs\Product\Tailoring
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTailoring::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/product-tailoring/{ID} [operationId: delete.by.projectKey.product-tailoring.by.ID] */
    /**
     * Delete ProductTailoring by ID
     *
     * Generates the [ProductTailoringDeleted](ctp:api:type:ProductTailoringDeletedMessage) Message.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTailoring\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTailoring\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Product\Tailoring
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTailoring::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/product-tailoring/{ID} [operationId: get.by.projectKey.product-tailoring.by.ID] */
    /**
     * Get ProductTailoring by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTailoring\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTailoring\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Product\Tailoring
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTailoring::class)->getByID($identifier, $query);
    }

    /** POST /{projectKey}/product-tailoring/{ID} [operationId: post.by.projectKey.product-tailoring.by.ID] */
    /**
     * Update ProductTailoring by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTailoring\ByID $identifier, \CommercetoolsSDK\DTOs\Product\TailoringUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTailoring\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Product\Tailoring
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTailoring::class)->postByID($identifier, $body, $query);
    }
}
