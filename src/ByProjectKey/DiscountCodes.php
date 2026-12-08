<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class DiscountCodes extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/discount-codes [operationId: get.by.projectKey.discount-codes] */
    /**
     * Query DiscountCodes
     *
     * Deprecated OAuth 2.0 Scope: `view_orders:{projectKey}`
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountCodes\Get $query = null): \CommercetoolsSDK\DTOs\Discount\CodePagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountCodes::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/discount-codes [operationId: head.by.projectKey.discount-codes] */
    /**
     * Check if DiscountCode exists by Query Predicate
     *
     * Checks if one or more DiscountCodes exist for the provided query predicate. Returns a `200` status if any DiscountCodes match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountCodes\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountCodes::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/discount-codes [operationId: post.by.projectKey.discount-codes] */
    /**
     * Create DiscountCode
     *
     * Creating a Discount Code produces the [DiscountCodeCreated](ctp:api:type:DiscountCodeCreatedMessage) Message.
     *
     * Deprecated OAuth 2.0 Scope: `manage_orders:{projectKey}`
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Discount\CodeDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountCodes\Post $query = null): \CommercetoolsSDK\DTOs\Discount\Code
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountCodes::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/discount-codes/{ID} [operationId: delete.by.projectKey.discount-codes.by.ID] */
    /**
     * Delete DiscountCode by ID
     *
     * Deleting a Discount Code produces the [DiscountCodeDeleted](ctp:api:type:DiscountCodeDeletedMessage) Message.
     *
     * Deprecated OAuth 2.0 Scope: `manage_orders:{projectKey}`
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountCodes\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountCodes\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Discount\Code
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountCodes::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/discount-codes/{ID} [operationId: get.by.projectKey.discount-codes.by.ID] */
    /**
     * Get DiscountCode by ID
     *
     * Deprecated OAuth 2.0 Scope: `view_orders:{projectKey}`
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountCodes\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountCodes\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Discount\Code
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountCodes::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/discount-codes/{ID} [operationId: head.by.projectKey.discount-codes.by.ID] */
    /**
     * Check if DiscountCode exists by ID
     *
     * Checks if a DiscountCode exists with the provided `id`. Returns a `200` status if the DiscountCode exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountCodes\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountCodes::class)->headByID($identifier);
    }

    /** POST /{projectKey}/discount-codes/{ID} [operationId: post.by.projectKey.discount-codes.by.ID] */
    /**
     * Update DiscountCode by ID
     *
     * Deprecated OAuth 2.0 Scope: `manage_orders:{projectKey}`
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountCodes\ByID $identifier, \CommercetoolsSDK\DTOs\Discount\CodeUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountCodes\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Discount\Code
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountCodes::class)->postByID($identifier, $body, $query);
    }
}
