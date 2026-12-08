<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class CustomObjects extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/custom-objects [operationId: get.by.projectKey.custom-objects] */
    /**
     * Query CustomObjects
     *
     * For performance reasons, it is highly advisable to query for Custom Objects in a container by using the `container` field in the `where` predicate.
     *
     * This endpoint is deprecated and replaced by the [Query CustomObjects in Container](ctp:api:endpoint:/{projectKey}/custom-objects/{container}:GET) endpoint.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomObjects\Get $query = null): \CommercetoolsSDK\DTOs\Custom\ObjectPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomObjects::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/custom-objects [operationId: head.by.projectKey.custom-objects] */
    /**
     * Check if CustomObject exists by Query Predicate
     *
     * Checks if one or more CustomObjects exist for the provided query predicate. Returns a `200` status if any CustomObjects match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomObjects\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomObjects::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/custom-objects [operationId: post.by.projectKey.custom-objects] */
    /**
     * Create or update CustomObject
     *
     * If an object with the given container/key exists, the object will be replaced with the new value and the version is incremented.
     * If the request contains a version and an object with the given container/key, then the version must match the version of the existing object. Concurrent updates to the same Custom Object returns a [ConcurrentModification](ctp:api:type:ConcurrentModificationError) error even if the version is not provided.
     *
     * Fields within `value` that have `null` values **are not saved**.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Custom\ObjectDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomObjects\Post $query = null): \CommercetoolsSDK\DTOs\CustomObject
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomObjects::class)->post($projectKey, $body, $query);
    }

    /** GET /{projectKey}/custom-objects/{container} [operationId: get.by.projectKey.custom-objects.by.container] */
    /**
     * Query CustomObjects
     */
    public static function getByContainer(\CommercetoolsSDK\PathParams\ByProjectKey\CustomObjects\ByContainer $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomObjects\ByContainer\Get $query = null): \CommercetoolsSDK\DTOs\Custom\ObjectPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomObjects::class)->getByContainer($identifier, $query);
    }
}
