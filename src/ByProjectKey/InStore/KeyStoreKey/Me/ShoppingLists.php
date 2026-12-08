<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Me;

final class ShoppingLists extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/me/shopping-lists [operationId: get.by.projectKey.in-store.key={storeKey}.me.shopping-lists] */
    /**
     * Query My ShoppingLists in Store
     *
     * Retrieves ShoppingLists for the authenticated Customer or anonymous user in a [Store](ctp:api:type:Store). Returns `200 OK` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no ShoppingLists exist in a Store.
     * - If a ShoppingList exists but does not have a `store` specified, or the `store` field references a different Store.
     * - If a ShoppingList exists in a Store but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\Get $query = null): \CommercetoolsSDK\DTOs\ShoppingList\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/me/shopping-lists [operationId: head.by.projectKey.in-store.key={storeKey}.me.shopping-lists] */
    /**
     * Check if My ShoppingList exists in Store by Query Predicate
     *
     * Checks if one or more ShoppingLists exist for the provided query predicate for the authenticated Customer or anonymous user in a [Store](ctp:api:type:Store). Returns `200 OK` status if successful.
     *
     * A [Not Found](/api/errors#404-not-found) error is returned in the following scenarios:
     *
     * - If no ShoppingLists exist for the provided query predicate in a Store.
     * - If a ShoppingList matches the query predicate but does not have a `store` specified, or the `store` field references a different Store.
     * - If a ShoppingList exists in a Store but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists::class)->head($identifier, $query);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/me/shopping-lists [operationId: post.by.projectKey.in-store.key={storeKey}.me.shopping-lists] */
    /**
     * Create My ShoppingList in Store
     *
     * Creates a ShoppingList for the authenticated Customer or anonymous user in a [Store](ctp:api:type:Store). The `customer` or `anonymousId` field on the ShoppingList is automatically set based on the given [customer:{id}](/scopes#internal-oauth) or [anonymous_id:{id}](/scopes#internal-oauth) scope.
     *
     * When using this endpoint, the `store` field of a ShoppingList is always set to the Store specified in the path parameter.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists $identifier, \CommercetoolsSDK\DTOs\My\ShoppingListDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\Post $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists::class)->post($identifier, $body, $query);
    }

    /** DELETE /{projectKey}/in-store/key={storeKey}/me/shopping-lists/{ID} [operationId: delete.by.projectKey.in-store.key={storeKey}.me.shopping-lists.by.ID] */
    /**
     * Delete My ShoppingList in Store by ID
     *
     * Deletes a ShoppingList in a [Store](ctp:api:type:Store). Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no ShoppingList matches the provided `id` in a Store.
     * - If a ShoppingList matches the provided `id` but does not have a `store` specified, or the `store` field references a different Store.
     * - If a ShoppingList matches the provided `id` in a Store but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/me/shopping-lists/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.me.shopping-lists.by.ID] */
    /**
     * Get My ShoppingList in Store by ID
     *
     * Retrieves a ShoppingList with the provided `id` for the authenticated Customer or anonymous user in a [Store](ctp:api:type:Store). Returns `200 OK` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no ShoppingList matches the provided `id` in a Store.
     * - If a ShoppingList matches the provided `id` but does not have a `store` specified, or the `store` field references a different Store.
     * - If a ShoppingList matches the provided `id` in a Store but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\ByID\Get $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/me/shopping-lists/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.me.shopping-lists.by.ID] */
    /**
     * Check if My ShoppingList exists in Store by ID
     *
     * Checks if a ShoppingList exists with the provided `id` for the authenticated Customer or anonymous user in a [Store](ctp:api:type:Store). Returns a `200` status if successful.
     *
     * A [Not Found](/api/errors#404-not-found) error is returned in the following scenarios:
     *
     * - If no ShoppingList matches the provided `id` in a Store.
     * - If a ShoppingList matches the provided `id` but does not have a `store` specified, or the `store` field references a different Store.
     * - If a ShoppingList matches the provided `id` in a Store but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists::class)->headByID($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/me/shopping-lists/{ID} [operationId: post.by.projectKey.in-store.key={storeKey}.me.shopping-lists.by.ID] */
    /**
     * Update My ShoppingList in Store by ID
     *
     * Updates a ShoppingList for the authenticated Customer or anonymous user in a [Store](ctp:api:type:Store) using one or more [update actions](/api/projects/me-shoppingLists#update-actions). Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no ShoppingList matches the provided `id` in a Store.
     * - If a ShoppingList matches the provided `id` but does not have a `store` specified, or the `store` field references a different Store.
     * - If a ShoppingList matches the provided `id` in a Store but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\ByID $identifier, \CommercetoolsSDK\DTOs\My\ShoppingListUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists\ByID\Post $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Me\ShoppingLists::class)->postByID($identifier, $body, $query);
    }
}
