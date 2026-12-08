<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me\ShoppingLists;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/me/shopping-lists/key={key} [operationId: delete.by.projectKey.me.shopping-lists.key={key}] */
    /**
     * Delete My ShoppingList by Key
     *
     * Deletes a ShoppingList for the authenticated Customer or anonymous user. Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no ShoppingList exists with the provided `key`.
     * - If a ShoppingList exists but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Me\ShoppingLists\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\ShoppingLists\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\ShoppingLists\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/me/shopping-lists/key={key} [operationId: get.by.projectKey.me.shopping-lists.key={key}] */
    /**
     * Get My ShoppingList by Key
     *
     * Retrieves a ShoppingList with the provided `key` for the authenticated Customer or anonymous user. Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no ShoppingList exists with the provided `key`.
     * - If a ShoppingList exists but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Me\ShoppingLists\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\ShoppingLists\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\ShoppingLists\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/me/shopping-lists/key={key} [operationId: head.by.projectKey.me.shopping-lists.key={key}] */
    /**
     * Check if My ShoppingList exists by Key
     *
     * Checks if a ShoppingList exists with the provided `key` for the authenticated Customer or anonymous user. Returns a `200` status if successful.
     *
     * A [Not Found](/api/errors#404-not-found) error is returned in the following scenarios:
     *
     * - If no ShoppingList exists with the provided `key`.
     * - If a ShoppingList exists but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Me\ShoppingLists\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\ShoppingLists\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/me/shopping-lists/key={key} [operationId: post.by.projectKey.me.shopping-lists.key={key}] */
    /**
     * Update My ShoppingList by Key
     *
     * Updates a ShoppingList for the authenticated Customer or anonymous user using one or more [update actions](/api/projects/me-shoppingLists#update-actions).  Returns a `200` status if successful.
     *
     * A [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned in the following scenarios:
     *
     * - If no ShoppingList exists for the provided `key`.
     * - If a ShoppingList exists but does not contain either an `anonymousId` that matches the [anonymous_id:{id}](/scopes#internal-oauth) scope, or a `customer` with `id` value that matches the [customer:{id}](/scopes#internal-oauth) scope.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Me\ShoppingLists\KeyKey $identifier, \CommercetoolsSDK\DTOs\My\ShoppingListUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\ShoppingLists\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\ShoppingLists\KeyKey::class)->post($identifier, $body, $query);
    }
}
