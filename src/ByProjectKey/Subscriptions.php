<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Subscriptions extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/subscriptions [operationId: get.by.projectKey.subscriptions] */
    /**
     * Query Subscriptions
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Subscriptions\Get $query = null): \CommercetoolsSDK\DTOs\Subscription\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Subscriptions::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/subscriptions [operationId: head.by.projectKey.subscriptions] */
    /**
     * Check if Subscription exists by Query Predicate
     *
     * Checks if one or more Subscriptions exist for the provided query predicate. Returns a `200` status if any Subscriptions match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Subscriptions\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Subscriptions::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/subscriptions [operationId: post.by.projectKey.subscriptions] */
    /**
     * Create Subscription
     *
     * A test notification is sent to ensure the correct configuration of the Destination. If the notification cannot be delivered, the Subscription will not be created. The payload of the test notification is of type [ResourceCreated](/api/projects/subscriptions#resourcecreateddeliverypayload) for the `resourceTypeId` `subscription`.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Subscription\Draft $body): \CommercetoolsSDK\DTOs\Subscription
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Subscriptions::class)->post($projectKey, $body);
    }

    /** DELETE /{projectKey}/subscriptions/{ID} [operationId: delete.by.projectKey.subscriptions.by.ID] */
    /**
     * Delete Subscription by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Subscriptions\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Subscriptions\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Subscription
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Subscriptions::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/subscriptions/{ID} [operationId: get.by.projectKey.subscriptions.by.ID] */
    /**
     * Get Subscription by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Subscriptions\ByID $identifier): \CommercetoolsSDK\DTOs\Subscription
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Subscriptions::class)->getByID($identifier);
    }

    /** HEAD /{projectKey}/subscriptions/{ID} [operationId: head.by.projectKey.subscriptions.by.ID] */
    /**
     * Check if Subscription exists by ID
     *
     * Checks if a Subscription exists with the provided `id`. Returns a `200` status if the Subscription exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Subscriptions\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Subscriptions::class)->headByID($identifier);
    }

    /** POST /{projectKey}/subscriptions/{ID} [operationId: post.by.projectKey.subscriptions.by.ID] */
    /**
     * Update Subscription by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Subscriptions\ByID $identifier, \CommercetoolsSDK\DTOs\Subscription\Update $body): \CommercetoolsSDK\DTOs\Subscription
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Subscriptions::class)->postByID($identifier, $body);
    }
}
