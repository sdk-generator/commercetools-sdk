<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Extensions;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/extensions/key={key} [operationId: delete.by.projectKey.extensions.key={key}] */
    /**
     * Delete Extension by Key
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Extensions\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Extensions\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Extension
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Extensions\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/extensions/key={key} [operationId: get.by.projectKey.extensions.key={key}] */
    /**
     * Get Extension by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Extensions\KeyKey $identifier): \CommercetoolsSDK\DTOs\Extension
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Extensions\KeyKey::class)->get($identifier);
    }

    /** HEAD /{projectKey}/extensions/key={key} [operationId: head.by.projectKey.extensions.key={key}] */
    /**
     * Check if Extension exists by Key
     *
     * Checks if an Extension exists with the provided `key`. Returns a `200` status if the Extension exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Extensions\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Extensions\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/extensions/key={key} [operationId: post.by.projectKey.extensions.key={key}] */
    /**
     * Update Extension by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Extensions\KeyKey $identifier, \CommercetoolsSDK\DTOs\Extension\Update $body): \CommercetoolsSDK\DTOs\Extension
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Extensions\KeyKey::class)->post($identifier, $body);
    }
}
