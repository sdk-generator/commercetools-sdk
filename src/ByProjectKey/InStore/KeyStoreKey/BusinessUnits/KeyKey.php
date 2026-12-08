<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\BusinessUnits;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/in-store/key={storeKey}/business-units/key={key} [operationId: delete.by.projectKey.in-store.key={storeKey}.business-units.key={key}] */
    /**
     * Delete BusinessUnit in Store by Key
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/business-units/key={key} [operationId: get.by.projectKey.in-store.key={storeKey}.business-units.key={key}] */
    /**
     * Get BusinessUnit in Store by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/business-units/key={key} [operationId: head.by.projectKey.in-store.key={storeKey}.business-units.key={key}] */
    /**
     * Check if BusinessUnit exists in Store by Key
     *
     * Checks if a BusinessUnit exists with the provided `key`. Returns a `200` status if the BusinessUnit exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/business-units/key={key} [operationId: post.by.projectKey.in-store.key={storeKey}.business-units.key={key}] */
    /**
     * Update BusinessUnit in Store by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey $identifier, \CommercetoolsSDK\DTOs\BusinessUnit\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\KeyKey::class)->post($identifier, $body, $query);
    }
}
