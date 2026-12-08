<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Stores extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/stores [operationId: get.by.projectKey.stores] */
    /**
     * Query Stores
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Stores\Get $query = null): \CommercetoolsSDK\DTOs\Store\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Stores::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/stores [operationId: head.by.projectKey.stores] */
    /**
     * Check if Store exists by Query Predicate
     *
     * Checks if one or more Stores exist for the provided query predicate. Returns a `200` status if any Stores match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Stores\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Stores::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/stores [operationId: post.by.projectKey.stores] */
    /**
     * Create Store
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Store\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Stores\Post $query = null): \CommercetoolsSDK\DTOs\Store
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Stores::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/stores/{ID} [operationId: delete.by.projectKey.stores.by.ID] */
    /**
     * Delete Store by ID
     *
     * If the Store is referenced by a resource, a [ReferenceExists](ctp:api:type:ReferenceExistsError) error is returned.
     *
     * To avoid dependency conflicts, first delete all active and anonymous Carts that reference the Store, then delete all Orders.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Stores\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Stores\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Store
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Stores::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/stores/{ID} [operationId: get.by.projectKey.stores.by.ID] */
    /**
     * Get Store by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Stores\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Stores\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Store
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Stores::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/stores/{ID} [operationId: head.by.projectKey.stores.by.ID] */
    /**
     * Check if Store exists by ID
     *
     * Checks if a Store exists with the provided `id`. Returns a `200` status if the Store exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Stores\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Stores::class)->headByID($identifier);
    }

    /** POST /{projectKey}/stores/{ID} [operationId: post.by.projectKey.stores.by.ID] */
    /**
     * Update Store by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Stores\ByID $identifier, \CommercetoolsSDK\DTOs\Store\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Stores\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Store
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Stores::class)->postByID($identifier, $body, $query);
    }
}
