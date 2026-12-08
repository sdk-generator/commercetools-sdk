<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Carts;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/in-store/key={storeKey}/carts/key={key} [operationId: delete.by.projectKey.in-store.key={storeKey}.carts.key={key}] */
    /**
     * Delete Cart in Store by Key
     *
     * Deletes a Cart in a [Store](ctp:api:type:Store).
     *
     * If the Cart exists in the Project but does not have a `store` specified, or the `store` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Carts\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Carts\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Carts\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/carts/key={key} [operationId: get.by.projectKey.in-store.key={storeKey}.carts.key={key}] */
    /**
     * Get Cart in Store by Key
     *
     * Retrieves a Cart with the provided `key` in a [Store](ctp:api:type:Store).
     *
     * If the Cart exists in the Project but does not have a `store` specified, or the `store` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     *
     * To ensure the Cart is up-to-date with current values (such as Prices and Discounts), use the [Recalculate](ctp:api:type:CartRecalculateAction) update action.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Carts\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Carts\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Carts\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/carts/key={key} [operationId: head.by.projectKey.in-store.key={storeKey}.carts.key={key}] */
    /**
     * Check if Cart exists in Store by Key
     *
     * Checks if a Cart exists with the provided `key` in a [Store](ctp:api:type:Store). Returns a `200` status if the Cart exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Carts\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Carts\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/carts/key={key} [operationId: post.by.projectKey.in-store.key={storeKey}.carts.key={key}] */
    /**
     * Update Cart in Store by Key
     *
     * Updates a Cart in a [Store](ctp:api:type:Store) using one or more [update actions](/api/projects/carts#update-actions).
     *
     * If the Cart exists in the Project but does not have a `store` specified, or the `store` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Carts\KeyKey $identifier, \CommercetoolsSDK\DTOs\Cart\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Carts\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Carts\KeyKey::class)->post($identifier, $body, $query);
    }
}
