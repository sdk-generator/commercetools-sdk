<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Subscriptions;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/subscriptions/key={key} [operationId: delete.by.projectKey.subscriptions.key={key}] */
    /**
     * Delete Subscription by Key
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Subscriptions\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Subscriptions\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Subscription
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Subscriptions\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/subscriptions/key={key} [operationId: get.by.projectKey.subscriptions.key={key}] */
    /**
     * Get Subscription by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Subscriptions\KeyKey $identifier): \CommercetoolsSDK\DTOs\Subscription
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Subscriptions\KeyKey::class)->get($identifier);
    }

    /** HEAD /{projectKey}/subscriptions/key={key} [operationId: head.by.projectKey.subscriptions.key={key}] */
    /**
     * Check if Subscription exists by Key
     *
     * Checks if a Subscription exists with the provided `key`. Returns a `200` status if the Subscription exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Subscriptions\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Subscriptions\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/subscriptions/key={key} [operationId: post.by.projectKey.subscriptions.key={key}] */
    /**
     * Update Subscription by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Subscriptions\KeyKey $identifier, \CommercetoolsSDK\DTOs\Subscription\Update $body): \CommercetoolsSDK\DTOs\Subscription
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Subscriptions\KeyKey::class)->post($identifier, $body);
    }
}
