<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me\BusinessUnits;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/me/business-units/key={key} [operationId: get.by.projectKey.me.business-units.key={key}] */
    /**
     * Get My Business Unit by Key
     *
     * Returns a Business Unit for a given `key`. Returns a `200` status if the Business Unit exists and the Customer has access to it, or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Me\BusinessUnits\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\BusinessUnits\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\BusinessUnits\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/me/business-units/key={key} [operationId: head.by.projectKey.me.business-units.key={key}] */
    /**
     * Check if My Business Unit exists by Key
     *
     * Checks if a BusinessUnit exists with the provided `key`. Returns a `200` status if the Business Unit exists and the Customer has access to it, or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Me\BusinessUnits\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\BusinessUnits\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/me/business-units/key={key} [operationId: post.by.projectKey.me.business-units.key={key}] */
    /**
     * Update My Business Unit by Key
     *
     * Updates a Business Unit for a given `key`. Returns a `200` status if the Business Unit exists and the Customer has access to it, or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Me\BusinessUnits\KeyKey $identifier, \CommercetoolsSDK\DTOs\My\BusinessUnitUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\BusinessUnits\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\BusinessUnits\KeyKey::class)->post($identifier, $body, $query);
    }
}
