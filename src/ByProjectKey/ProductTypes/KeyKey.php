<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ProductTypes;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/product-types/key={key} [operationId: delete.by.projectKey.product-types.key={key}] */
    /**
     * Delete ProductType by Key
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTypes\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Product\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/product-types/key={key} [operationId: get.by.projectKey.product-types.key={key}] */
    /**
     * Get ProductType by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTypes\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Product\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/product-types/key={key} [operationId: head.by.projectKey.product-types.key={key}] */
    /**
     * Check if ProductType exists by Key
     *
     * Checks if a ProductType exists with the provided `key`. Returns a `200` status if the ProductType exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/product-types/key={key} [operationId: post.by.projectKey.product-types.key={key}] */
    /**
     * Update ProductType by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTypes\KeyKey $identifier, \CommercetoolsSDK\DTOs\Product\TypeUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTypes\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Product\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTypes\KeyKey::class)->post($identifier, $body, $query);
    }
}
