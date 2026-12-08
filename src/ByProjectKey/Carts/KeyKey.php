<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Carts;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/carts/key={key} [operationId: delete.by.projectKey.carts.key={key}] */
    /**
     * Delete Cart by Key
     *
     * Deletes a Cart in the Project.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Carts\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Carts\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Carts\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/carts/key={key} [operationId: get.by.projectKey.carts.key={key}] */
    /**
     * Get Cart by Key
     *
     * Retrieves a Cart with the provided `key`.
     * To ensure the Cart is up-to-date with current values (such as Prices and Discounts), use the [Recalculate](ctp:api:type:CartRecalculateAction) update action.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Carts\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Carts\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Carts\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/carts/key={key} [operationId: head.by.projectKey.carts.key={key}] */
    /**
     * Check if Cart exists by Key
     *
     * Checks if a Cart exists with the provided `key`. Returns a `200` status if the Cart exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Carts\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Carts\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/carts/key={key} [operationId: post.by.projectKey.carts.key={key}] */
    /**
     * Update Cart by Key
     *
     * Updates a Cart in the Project using one or more [update actions](/api/projects/carts#update-actions).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Carts\KeyKey $identifier, \CommercetoolsSDK\DTOs\Cart\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Carts\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Carts\KeyKey::class)->post($identifier, $body, $query);
    }
}
