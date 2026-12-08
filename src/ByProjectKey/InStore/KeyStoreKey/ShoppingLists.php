<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class ShoppingLists extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/shopping-lists [operationId: get.by.projectKey.in-store.key={storeKey}.shopping-lists] */
    /**
     * Query ShoppingLists in Store
     *
     * Retrieves ShoppingLists in a [Store](ctp:api:type:Store).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\Get $query = null): \CommercetoolsSDK\DTOs\ShoppingList\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/shopping-lists [operationId: head.by.projectKey.in-store.key={storeKey}.shopping-lists] */
    /**
     * Check if ShoppingList exists in Store by Query Predicate
     *
     * Checks if one or more ShoppingLists exist for the provided query predicate in a [Store](ctp:api:type:Store). Returns a `200` status if any ShoppingLists match the query predicate or, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists::class)->head($identifier, $query);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/shopping-lists [operationId: post.by.projectKey.in-store.key={storeKey}.shopping-lists] */
    /**
     * Create ShoppingList in Store
     *
     * Creates a ShoppingList in a [Store](ctp:api:type:Store).
     * When using this endpoint, the `store` field of a ShoppingList is always set to the [Store](ctp:api:type:Store) specified in the path parameter.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists $identifier, \CommercetoolsSDK\DTOs\ShoppingList\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\Post $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists::class)->post($identifier, $body, $query);
    }

    /** DELETE /{projectKey}/in-store/key={storeKey}/shopping-lists/{ID} [operationId: delete.by.projectKey.in-store.key={storeKey}.shopping-lists.by.ID] */
    /**
     * Delete ShoppingList in Store by ID
     *
     * Deletes a ShoppingList in a [Store](ctp:api:type:Store).
     * If a ShoppingList exists in a Project but does _not_ have the `store` field, or the `store` field references a different Store,
     * the [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/shopping-lists/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.shopping-lists.by.ID] */
    /**
     * Get ShoppingList in Store by ID
     *
     * Retrieves a ShoppingList with the provided `id` in a [Store](ctp:api:type:Store).
     * If a ShoppingList exists in a Project but does _not_ have the `store` field, or the `store` field references a different Store,
     * the [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\ByID\Get $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/shopping-lists/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.shopping-lists.by.ID] */
    /**
     * Check if ShoppingList exists in Store by ID
     *
     * Checks if a ShoppingList exists with the provided `id` in a [Store](ctp:api:type:Store). Returns a `200` status if the ShoppingList exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists::class)->headByID($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/shopping-lists/{ID} [operationId: post.by.projectKey.in-store.key={storeKey}.shopping-lists.by.ID] */
    /**
     * Update ShoppingList in Store by ID
     *
     * Updates a ShoppingList in a [Store](ctp:api:type:Store) using one or more [update actions](/api/projects/shoppingLists#update-actions).
     * If a ShoppingList exists in a Project but does _not_ have the `store` field, or the `store` field references a different Store,
     * the [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\ByID $identifier, \CommercetoolsSDK\DTOs\ShoppingList\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\ByID\Post $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists::class)->postByID($identifier, $body, $query);
    }
}
