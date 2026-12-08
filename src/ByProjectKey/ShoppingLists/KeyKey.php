<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ShoppingLists;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/shopping-lists/key={key} [operationId: delete.by.projectKey.shopping-lists.key={key}] */
    /**
     * Delete ShoppingList by Key
     *
     * Deletes a ShoppingList in the Project.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\ShoppingLists\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ShoppingLists\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShoppingLists\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/shopping-lists/key={key} [operationId: get.by.projectKey.shopping-lists.key={key}] */
    /**
     * Get ShoppingList by Key
     *
     * Retrieves a ShoppingList with the provided `key`.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\ShoppingLists\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ShoppingLists\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShoppingLists\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/shopping-lists/key={key} [operationId: head.by.projectKey.shopping-lists.key={key}] */
    /**
     * Check if ShoppingList exists by Key
     *
     * Checks if a ShoppingList exists with the provided `key`. Returns a `200` status if the ShoppingList exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\ShoppingLists\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShoppingLists\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/shopping-lists/key={key} [operationId: post.by.projectKey.shopping-lists.key={key}] */
    /**
     * Update ShoppingList by Key
     *
     * Updates a ShoppingList in the Project using one or more [update actions](/api/projects/shoppingLists#update-actions).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\ShoppingLists\KeyKey $identifier, \CommercetoolsSDK\DTOs\ShoppingList\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ShoppingLists\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShoppingLists\KeyKey::class)->post($identifier, $body, $query);
    }
}
