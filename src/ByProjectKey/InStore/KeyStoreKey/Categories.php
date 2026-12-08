<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class Categories extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/categories [operationId: get.by.projectKey.in-store.key={storeKey}.categories] */
    /**
     * Query Categories in Store
     *
     * Retrieves [Categories](ctp:api:type:Category) that are either assigned to the specified [Store](ctp:api:type:Store) or global.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Categories\Get $query = null): \CommercetoolsSDK\DTOs\Category\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Categories::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/categories [operationId: head.by.projectKey.in-store.key={storeKey}.categories] */
    /**
     * Check if Category exists in Store by Query Predicate
     *
     * Checks if one or more Categories exist in the [Store](ctp:api:type:Store) for the provided query predicate. Returns a `200` status if any Categories match the query predicate, or a `404` status otherwise.
     *
     * For global Categories, use the [Check if Category exists by Query Predicate](ctp:api:endpoint:/{projectKey}/categories:HEAD) endpoint.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Categories\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Categories::class)->head($identifier, $query);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/categories [operationId: post.by.projectKey.in-store.key={storeKey}.categories] */
    /**
     * Create Category in Store
     *
     * Creates a [Category](ctp:api:type:Category) in the specified [Store](ctp:api:type:Store).
     *
     * For global Categories, use the [Create Category](ctp:api:endpoint:/{projectKey}/categories:POST) endpoint.
     *
     * Creating a Category with a `parent` locks that parent Category. For details, see [Category tree locking](/api/product-catalog-apis-overview#category-tree-locking).
     *
     * Creating a Category produces the [CategoryCreated](ctp:api:type:CategoryCreatedMessage) Message.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories $identifier, \CommercetoolsSDK\DTOs\Category\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Categories\Post $query = null): \CommercetoolsSDK\DTOs\Category
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Categories::class)->post($identifier, $body, $query);
    }

    /** DELETE /{projectKey}/in-store/key={storeKey}/categories/{ID} [operationId: delete.by.projectKey.in-store.key={storeKey}.categories.by.ID] */
    /**
     * Delete Category in Store by ID
     *
     * Deletes a [Category](ctp:api:type:Category) by its `id` in the specified [Store](ctp:api:type:Store).
     *
     * To delete a global Category, use the [Delete Category by ID](ctp:api:endpoint:/{projectKey}/categories/{id}:DELETE) endpoint.
     *
     * If you do not have permissions for a Store the Category is assigned to, an [Unauthorized](ctp:api:type:UnauthorizedError) error is returned.
     *
     * If the Category does not exist in the Store, a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Categories\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Category
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Categories::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/categories/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.categories.by.ID] */
    /**
     * Get Category in Store by ID
     *
     * Retrieves a [Category](ctp:api:type:Category) by its `id` if it is assigned to the specified [Store](ctp:api:type:Store) or is global.
     *
     * For global Categories, use the [Get Category by ID](ctp:api:endpoint:/{projectKey}/categories/{id}:GET) endpoint.
     *
     * If the Category does not exist in the Store, a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Categories\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Category
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Categories::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/categories/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.categories.by.ID] */
    /**
     * Check if Category exists in Store by ID
     *
     * Checks if a Category exists with the provided `id` in the specified [Store](ctp:api:type:Store). Returns a `200` status if the Category exists in the Store or is global, or a `404` status otherwise.
     *
     * For global Categories, use the [Check if Category exists by ID](ctp:api:endpoint:/{projectKey}/categories/{id}:HEAD) endpoint.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Categories::class)->headByID($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/categories/{ID} [operationId: post.by.projectKey.in-store.key={storeKey}.categories.by.ID] */
    /**
     * Update Category in Store by ID
     *
     * Updates a [Category](ctp:api:type:Category) by its `id` in the specified [Store](ctp:api:type:Store).
     *
     * To update a global Category, use the [Update Category by ID](ctp:api:endpoint:/{projectKey}/categories/{id}:POST) endpoint.
     *
     * If the Category does not exist in the Store, a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories\ByID $identifier, \CommercetoolsSDK\DTOs\Category\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Categories\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Category
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Categories::class)->postByID($identifier, $body, $query);
    }
}
