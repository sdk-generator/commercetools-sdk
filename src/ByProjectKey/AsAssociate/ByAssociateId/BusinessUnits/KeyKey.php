<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/as-associate/{associateId}/business-units/key={key} [operationId: get.by.projectKey.as-associate.by.associateId.business-units.key={key}] */
    /**
     * Get BusinessUnit by Key as Associate
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/as-associate/{associateId}/business-units/key={key} [operationId: head.by.projectKey.as-associate.by.associateId.business-units.key={key}] */
    /**
     * Check if BusinessUnit exists by Key as Associate
     *
     * Checks if a BusinessUnit exists with the provided `key`. Returns a `200` status if the BusinessUnit exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/as-associate/{associateId}/business-units/key={key} [operationId: post.by.projectKey.as-associate.by.associateId.business-units.key={key}] */
    /**
     * Update BusinessUnit by Key as Associate
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\KeyKey $identifier, \CommercetoolsSDK\DTOs\BusinessUnit\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\KeyKey::class)->post($identifier, $body, $query);
    }
}
