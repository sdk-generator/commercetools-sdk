<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me;

final class ShoppingLists extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/me/shopping-lists [operationId: get.by.projectKey.me.shopping-lists] */
    /**
     * Query My ShoppingLists
     *
     * Retrieves ShoppingLists for the authenticated Customer or anonymous user. Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no ShoppingList exists for the provided query predicate.
     * - If a ShoppingList exists but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\ShoppingLists\Get $query = null): \CommercetoolsSDK\DTOs\ShoppingList\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\ShoppingLists::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/me/shopping-lists [operationId: head.by.projectKey.me.shopping-lists] */
    /**
     * Check if My ShoppingList exists by Query Predicate
     *
     * Checks if one or more ShoppingLists exist for the provided query predicate for the authenticated Customer or anonymous user. Returns a `200` status if successful.
     *
     * A [Not Found](/api/errors#404-not-found) error is returned in the following scenarios:
     *
     * - If no ShoppingList exists for the provided query predicate.
     * - If a ShoppingList exists but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\ShoppingLists\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\ShoppingLists::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/me/shopping-lists [operationId: post.by.projectKey.me.shopping-lists] */
    /**
     * Create My ShoppingList
     *
     * Creates a ShoppingList for the authenticated Customer or anonymous user. The `customerId` or `anonymousId` on the ShoppingList is automatically set based on the given [customer:{id}](/scopes#internal-oauth) or [anonymous_id:{id}](/scopes#internal-oauth) scope.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\My\ShoppingListDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\ShoppingLists\Post $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\ShoppingLists::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/me/shopping-lists/{ID} [operationId: delete.by.projectKey.me.shopping-lists.by.ID] */
    /**
     * Delete My ShoppingList by ID
     *
     * Deletes a ShoppingList for the authenticated Customer or anonymous user. Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no ShoppingList exists with the provided `id`.
     * - If a ShoppingList exists but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\ShoppingLists\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\ShoppingLists\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\ShoppingLists::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/me/shopping-lists/{ID} [operationId: get.by.projectKey.me.shopping-lists.by.ID] */
    /**
     * Get My ShoppingList by ID
     *
     * Retrieves a ShoppingList with the provided `id` for the authenticated Customer or anonymous user. Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no ShoppingList exists with the provided `id`.
     * - If a ShoppingList exists but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\ShoppingLists\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\ShoppingLists\ByID\Get $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\ShoppingLists::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/me/shopping-lists/{ID} [operationId: head.by.projectKey.me.shopping-lists.by.ID] */
    /**
     * Check if My ShoppingList exists by ID
     *
     * Checks if a ShoppingList exists with the provided `id` for the authenticated Customer or anonymous user. Returns a `200` status if successful.
     *
     * A [Not Found](/api/errors#404-not-found) error is returned in the following scenarios:
     *
     * - If no ShoppingList exists with the provided `id`.
     * - If a ShoppingList exists but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\ShoppingLists\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\ShoppingLists::class)->headByID($identifier);
    }

    /** POST /{projectKey}/me/shopping-lists/{ID} [operationId: post.by.projectKey.me.shopping-lists.by.ID] */
    /**
     * Update My ShoppingList by ID
     *
     * Updates a ShoppingList for the authenticated Customer or anonymous user using one or more [update actions](/api/projects/me-shoppingLists#update-actions).  Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no ShoppingList exists for the provided `id`.
     * - If a ShoppingList exists but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\ShoppingLists\ByID $identifier, \CommercetoolsSDK\DTOs\My\ShoppingListUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\ShoppingLists\ByID\Post $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\ShoppingLists::class)->postByID($identifier, $body, $query);
    }
}
