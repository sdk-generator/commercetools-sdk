<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Categories;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/categories/key={key} [operationId: delete.by.projectKey.categories.key={key}] */
    /**
     * Delete Category by Key
     *
     * Either the [scope](/api/scopes) `manage_products:{projectKey}` or `manage_categories:{projectKey}` is required.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Categories\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Categories\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Category
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Categories\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/categories/key={key} [operationId: get.by.projectKey.categories.key={key}] */
    /**
     * Get Category by Key
     *
     * Either the [scope](/api/scopes) `view_products:{projectKey}` or `view_categories:{projectKey}` is required.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Categories\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Categories\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Category
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Categories\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/categories/key={key} [operationId: head.by.projectKey.categories.key={key}] */
    /**
     * Check if Category exists by Key
     *
     * Checks if a Category exists with the provided `key`. Returns a `200` status if the Category exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Categories\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Categories\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/categories/key={key} [operationId: post.by.projectKey.categories.key={key}] */
    /**
     * Update Category by Key
     *
     * Either the [scope](/api/scopes) `manage_products:{projectKey}` or `manage_categories:{projectKey}` is required.
     *
     * The response status code is `200 OK`, unless the request contains a [Set Stores with Descendants](ctp:api:type:CategorySetStoresWithDescendantsAction), [Add Store with Descendants](ctp:api:type:CategoryAddStoreWithDescendantsAction), or [Remove Store with Descendants](ctp:api:type:CategoryRemoveStoreWithDescendantsAction) update action. In that case, the API responds with `202 Accepted`, and the returned Category contains a `warnings` field with a [StoreSettingOngoing](ctp:api:type:StoreSettingOngoingWarning) Warning.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Categories\KeyKey $identifier, \CommercetoolsSDK\DTOs\Category\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Categories\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Category
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Categories\KeyKey::class)->post($identifier, $body, $query);
    }
}
