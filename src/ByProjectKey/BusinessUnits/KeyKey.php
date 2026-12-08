<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\BusinessUnits;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/business-units/key={key} [operationId: delete.by.projectKey.business-units.key={key}] */
    /**
     * Delete BusinessUnit by Key
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\BusinessUnits\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/business-units/key={key} [operationId: get.by.projectKey.business-units.key={key}] */
    /**
     * Get BusinessUnit by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\BusinessUnits\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/business-units/key={key} [operationId: head.by.projectKey.business-units.key={key}] */
    /**
     * Check if BusinessUnit exists by Key
     *
     * Checks if a BusinessUnit exists with the provided `key`. Returns a `200` status if the BusinessUnit exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/business-units/key={key} [operationId: post.by.projectKey.business-units.key={key}] */
    /**
     * Update BusinessUnit by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\KeyKey $identifier, \CommercetoolsSDK\DTOs\BusinessUnit\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\BusinessUnits\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits\KeyKey::class)->post($identifier, $body, $query);
    }
}
