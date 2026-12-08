<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Categories;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/in-store/key={storeKey}/categories/key={key} [operationId: delete.by.projectKey.in-store.key={storeKey}.categories.key={key}] */
    /**
     * Delete Category in Store by Key
     *
     * Deletes a [Category](ctp:api:type:Category) by its `key` in the specified [Store](ctp:api:type:Store).
     *
     * To delete a global Category, use the [Delete Category by Key](ctp:api:endpoint:/{projectKey}/categories/key={key}:DELETE) endpoint.
     *
     * If you do not have permissions for a Store the Category is assigned to, an [Unauthorized](ctp:api:type:UnauthorizedError) error is returned.
     *
     * If the Category does not exist in the Store, a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Categories\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Category
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Categories\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/categories/key={key} [operationId: get.by.projectKey.in-store.key={storeKey}.categories.key={key}] */
    /**
     * Get Category in Store by Key
     *
     * Retrieves a [Category](ctp:api:type:Category) by its `key` in the specified [Store](ctp:api:type:Store).
     *
     * For global Categories, use the [Get Category by Key](ctp:api:endpoint:/{projectKey}/categories/key={key}:GET) endpoint.
     *
     * If the Category does not exist in the Store, a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Categories\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Category
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Categories\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/categories/key={key} [operationId: head.by.projectKey.in-store.key={storeKey}.categories.key={key}] */
    /**
     * Check if Category exists in Store by Key
     *
     * Checks if a Category exists with the provided `key` in the specified [Store](ctp:api:type:Store). Returns a `200` status if the Category exists in the Store or is global, or a `404` status otherwise.
     *
     * For global Categories, use the [Check if Category exists by Key](ctp:api:endpoint:/{projectKey}/categories/key={key}:HEAD) endpoint.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Categories\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/categories/key={key} [operationId: post.by.projectKey.in-store.key={storeKey}.categories.key={key}] */
    /**
     * Update Category in Store by Key
     *
     * Updates a [Category](ctp:api:type:Category) by its `key` in the specified [Store](ctp:api:type:Store).
     *
     * To update a global Category, use the [Update Category by Key](ctp:api:endpoint:/{projectKey}/categories/key={key}:POST) endpoint.
     *
     * If the Category does not exist in the Store, a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories\KeyKey $identifier, \CommercetoolsSDK\DTOs\Category\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Categories\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Category
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Categories\KeyKey::class)->post($identifier, $body, $query);
    }
}
