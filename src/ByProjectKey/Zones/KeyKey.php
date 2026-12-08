<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Zones;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/zones/key={key} [operationId: delete.by.projectKey.zones.key={key}] */
    /**
     * Delete Zone by Key
     *
     * Deletes a Zone in the Project.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Zones\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Zones\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Zone
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Zones\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/zones/key={key} [operationId: get.by.projectKey.zones.key={key}] */
    /**
     * Get Zone by Key
     *
     * Retrieves a Zone with the provided `key`.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Zones\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Zones\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Zone
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Zones\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/zones/key={key} [operationId: head.by.projectKey.zones.key={key}] */
    /**
     * Check if Zone exists by Key
     *
     * Checks if a Zone exists with the provided `key`. Returns a `200 OK` status if the Zone exists or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Zones\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Zones\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/zones/key={key} [operationId: post.by.projectKey.zones.key={key}] */
    /**
     * Update Zone by Key
     *
     * Updates a Zone in the Project using one or more [update actions](/api/projects/zones#update-actions).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Zones\KeyKey $identifier, \CommercetoolsSDK\DTOs\Zone\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Zones\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Zone
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Zones\KeyKey::class)->post($identifier, $body, $query);
    }
}
