<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/in-store/key={storeKey}/me/shopping-lists/key={key} [operationId: delete.by.projectKey.in-store.key={storeKey}.me.shopping-lists.key={key}] */
    /**
     * Delete My ShoppingList in Store by Key
     *
     * Deletes a ShoppingList in a [Store](ctp:api:type:Store). Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no ShoppingList matches the provided `key` in a Store.
     * - If a ShoppingList matches the provided `key` but does not have a `store` specified, or the `store` field references a different Store.
     * - If a ShoppingList matches the provided `key` in a Store but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/me/shopping-lists/key={key} [operationId: get.by.projectKey.in-store.key={storeKey}.me.shopping-lists.key={key}] */
    /**
     * Get My ShoppingList in Store by Key
     *
     * Retrieves a ShoppingList with the provided `key` for the authenticated Customer or anonymous user in a [Store](ctp:api:type:Store). Returns `200 OK` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no ShoppingList matches the provided `key` in a Store.
     * - If a ShoppingList matches the provided `key` but does not have a `store` specified, or the `store` field references a different Store.
     * - If a ShoppingList matches the provided `key` in a Store but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope,
     *     or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/me/shopping-lists/key={key} [operationId: head.by.projectKey.in-store.key={storeKey}.me.shopping-lists.key={key}] */
    /**
     * Check if My ShoppingList exists in Store by Key
     *
     * Checks if a ShoppingList exists with the provided `key` for the authenticated Customer or anonymous user in a [Store](ctp:api:type:Store). Returns a `200` status if successful.
     *
     * A [Not Found](/api/errors#404-not-found) error is returned in the following scenarios:
     *
     * - If no ShoppingList exists that matches the provided `key` in a Store.
     * - If a ShoppingList matches the provided `key` but does not have a `store` specified, or the `store` field references a different Store.
     * - If a ShoppingList matches the provided `key` in a Store but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/me/shopping-lists/key={key} [operationId: post.by.projectKey.in-store.key={storeKey}.me.shopping-lists.key={key}] */
    /**
     * Update My ShoppingList in Store by Key
     *
     * Updates a ShoppingList for the authenticated Customer or anonymous user in a [Store](ctp:api:type:Store) using one or more [update actions](/api/projects/me-shoppingLists#update-actions). Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no ShoppingList matches the provided `key` in a Store.
     * - If a ShoppingList matches the provided `key` but does not have a `store` specified, or the `store` field references a different Store.
     * - If a ShoppingList matches the provided `key` in a Store but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\KeyKey $identifier, \CommercetoolsSDK\DTOs\My\ShoppingListUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\KeyKey::class)->post($identifier, $body, $query);
    }
}
