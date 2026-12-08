<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\ShoppingLists;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/in-store/key={storeKey}/shopping-lists/key={key} [operationId: delete.by.projectKey.in-store.key={storeKey}.shopping-lists.key={key}] */
    /**
     * Delete ShoppingList in Store by Key
     *
     * Deletes a ShoppingList in a [Store](ctp:api:type:Store).
     * If a ShoppingList exists in a Project but does _not_ have the `store` field, or the `store` field references a different Store,
     * the [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/shopping-lists/key={key} [operationId: get.by.projectKey.in-store.key={storeKey}.shopping-lists.key={key}] */
    /**
     * Get ShoppingList in Store by Key
     *
     * Retrieves a ShoppingList with the provided `key` in a [Store](ctp:api:type:Store).
     * If a ShoppingList exists in a Project but does _not_ have the `store` field, or the `store` field references a different Store,
     * the [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/shopping-lists/key={key} [operationId: head.by.projectKey.in-store.key={storeKey}.shopping-lists.key={key}] */
    /**
     * Check if ShoppingList exists in Store by Key
     *
     * Checks if a ShoppingList exists with the provided `key` in a [Store](ctp:api:type:Store). Returns a `200` status if the ShoppingList exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/shopping-lists/key={key} [operationId: post.by.projectKey.in-store.key={storeKey}.shopping-lists.key={key}] */
    /**
     * Update ShoppingList in Store by Key
     *
     * Updates a ShoppingList in a [Store](ctp:api:type:Store) using one or more [update actions](/api/projects/shoppingLists#update-actions).
     * If a ShoppingList exists in a Project but does _not_ have the `store` field, or the `store` field references a different Store,
     * the [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey $identifier, \CommercetoolsSDK\DTOs\ShoppingList\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey::class)->post($identifier, $body, $query);
    }
}
