<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Channels;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/channels/key={key} [operationId: delete.by.projectKey.channels.key={key}] */
    /**
     * Delete Channel by Key
     *
     * If the Channel is referenced by a resource, a [ReferenceExists](ctp:api:type:ReferenceExistsError) error is returned.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Channels\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Channels\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Channel
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Channels\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/channels/key={key} [operationId: get.by.projectKey.channels.key={key}] */
    /**
     * Get Channel by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Channels\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Channels\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Channel
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Channels\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/channels/key={key} [operationId: head.by.projectKey.channels.key={key}] */
    /**
     * Check if Channel exists by Key
     *
     * Checks if a Channel exists with the provided `key`. Returns a `200` status if the Channel exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Channels\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Channels\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/channels/key={key} [operationId: post.by.projectKey.channels.key={key}] */
    /**
     * Update Channel by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Channels\KeyKey $identifier, \CommercetoolsSDK\DTOs\Channel\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Channels\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Channel
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Channels\KeyKey::class)->post($identifier, $body, $query);
    }
}
