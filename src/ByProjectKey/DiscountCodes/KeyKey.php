<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\DiscountCodes;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/discount-codes/key={key} [operationId: delete.by.projectKey.discount-codes.key={key}] */
    /**
     * Delete DiscountCode by Key
     *
     * Deleting a Discount Code produces the [DiscountCodeDeleted](ctp:api:type:DiscountCodeDeletedMessage) Message.
     *
     * Deprecated OAuth 2.0 Scope: `manage_orders:{projectKey}`
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountCodes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountCodes\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Discount\Code
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountCodes\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/discount-codes/key={key} [operationId: get.by.projectKey.discount-codes.key={key}] */
    /**
     * Get DiscountCode by Key
     *
     * Deprecated OAuth 2.0 Scope: `view_orders:{projectKey}`
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountCodes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountCodes\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Discount\Code
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountCodes\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/discount-codes/key={key} [operationId: head.by.projectKey.discount-codes.key={key}] */
    /**
     * Check if DiscountCode exists by Key
     *
     * Checks if a DiscountCode exists with the provided `key`. Returns a `200` status if the DiscountCode exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountCodes\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountCodes\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/discount-codes/key={key} [operationId: post.by.projectKey.discount-codes.key={key}] */
    /**
     * Update DiscountCode by Key
     *
     * Deprecated OAuth 2.0 Scope: `manage_orders:{projectKey}`
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountCodes\KeyKey $identifier, \CommercetoolsSDK\DTOs\Discount\CodeUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountCodes\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Discount\Code
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountCodes\KeyKey::class)->post($identifier, $body, $query);
    }
}
