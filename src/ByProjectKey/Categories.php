<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Categories extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/categories [operationId: get.by.projectKey.categories] */
    /**
     * Query Categories
     *
     * Either the [scope](/api/scopes) `view_products:{projectKey}` or `view_categories:{projectKey}` is required.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Categories\Get $query = null): \CommercetoolsSDK\DTOs\Category\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Categories::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/categories [operationId: head.by.projectKey.categories] */
    /**
     * Check if Category exists by Query Predicate
     *
     * Checks if one or more Categories exist for the provided query predicate. Returns a `200` status if any Categories match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Categories\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Categories::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/categories [operationId: post.by.projectKey.categories] */
    /**
     * Create Category
     *
     * Either the [scope](/api/scopes) `manage_products:{projectKey}` or `manage_categories:{projectKey}` is required.
     *
     * Creating a Category with a `parent` locks that parent Category. For details, see [Category tree locking](/api/product-catalog-apis-overview#category-tree-locking).
     *
     * Creating a Category produces the [CategoryCreated](ctp:api:type:CategoryCreatedMessage) Message.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Category\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Categories\Post $query = null): \CommercetoolsSDK\DTOs\Category
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Categories::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/categories/{ID} [operationId: delete.by.projectKey.categories.by.ID] */
    /**
     * Delete Category by ID
     *
     * Either the [scope](/api/scopes) `manage_products:{projectKey}` or `manage_categories:{projectKey}` is required.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Categories\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Categories\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Category
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Categories::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/categories/{ID} [operationId: get.by.projectKey.categories.by.ID] */
    /**
     * Get Category by ID
     *
     * Either the [scope](/api/scopes) `view_products:{projectKey}` or `view_categories:{projectKey}` is required.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Categories\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Categories\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Category
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Categories::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/categories/{ID} [operationId: head.by.projectKey.categories.by.ID] */
    /**
     * Check if Category exists by ID
     *
     * Checks if a Category exists with the provided `id`. Returns a `200` status if the Category exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Categories\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Categories::class)->headByID($identifier);
    }

    /** POST /{projectKey}/categories/{ID} [operationId: post.by.projectKey.categories.by.ID] */
    /**
     * Update Category by ID
     *
     * Either the [scope](/api/scopes) `manage_products:{projectKey}` or `manage_categories:{projectKey}` is required.
     *
     * The response status code is `200 OK`, unless the request contains a [Set Stores with Descendants](ctp:api:type:CategorySetStoresWithDescendantsAction), [Add Store with Descendants](ctp:api:type:CategoryAddStoreWithDescendantsAction), or [Remove Store with Descendants](ctp:api:type:CategoryRemoveStoreWithDescendantsAction) update action. In that case, the API responds with `202 Accepted`, and the returned Category contains a `warnings` field with a [StoreSettingOngoing](ctp:api:type:StoreSettingOngoingWarning) Warning.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Categories\ByID $identifier, \CommercetoolsSDK\DTOs\Category\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Categories\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Category
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Categories::class)->postByID($identifier, $body, $query);
    }
}
