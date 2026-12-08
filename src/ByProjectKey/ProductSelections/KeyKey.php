<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ProductSelections;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/product-selections/key={key} [operationId: delete.by.projectKey.product-selections.key={key}] */
    /**
     * Delete ProductSelection by Key
     *
     * Deletion will only succeed if the Product Selection is not assigned to any [Store](ctp:api:type:Store).
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductSelections\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Product\Selection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/product-selections/key={key} [operationId: get.by.projectKey.product-selections.key={key}] */
    /**
     * Get ProductSelection by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductSelections\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Product\Selection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/product-selections/key={key} [operationId: head.by.projectKey.product-selections.key={key}] */
    /**
     * Check if ProductSelection exists by Key
     *
     * Checks if a ProductSelection exists with the provided `key`. Returns a `200` status if the ProductSelection exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/product-selections/key={key} [operationId: post.by.projectKey.product-selections.key={key}] */
    /**
     * Update ProductSelection by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\ProductSelections\KeyKey $identifier, \CommercetoolsSDK\DTOs\Product\SelectionUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductSelections\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Product\Selection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductSelections\KeyKey::class)->post($identifier, $body, $query);
    }
}
