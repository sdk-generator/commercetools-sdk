<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/key={key} [operationId: delete.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.carts.key={key}] */
    /**
     * Delete Cart in BusinessUnit by Key as Associate
     *
     * If the Cart exists in the [Project](ctp:api:type:Project) but does not reference the requested [BusinessUnit](ctp:api:type:BusinessUnit), this method returns an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/key={key} [operationId: get.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.carts.key={key}] */
    /**
     * Get Cart in BusinessUnit by Key as Associate
     *
     * If the Cart exists in the [Project](ctp:api:type:Project) but does not reference the requested [BusinessUnit](ctp:api:type:BusinessUnit), this method returns an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/key={key} [operationId: head.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.carts.key={key}] */
    /**
     * Check if Cart exists in BusinessUnit by Key as Associate
     *
     * Checks if a Cart exists with the provided `key`. Returns a `200` status if the Cart exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/key={key} [operationId: post.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.carts.key={key}] */
    /**
     * Update Cart in BusinessUnit by Key as Associate
     *
     * If the Cart exists in the [Project](ctp:api:type:Project) but does not reference the requested [BusinessUnit](ctp:api:type:BusinessUnit), this method returns an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\KeyKey $identifier, \CommercetoolsSDK\DTOs\Cart\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\KeyKey::class)->post($identifier, $body, $query);
    }
}
