<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class BusinessUnits extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/business-units [operationId: get.by.projectKey.in-store.key={storeKey}.business-units] */
    /**
     * Query BusinessUnits in Store
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\BusinessUnits $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\Get $query = null): \CommercetoolsSDK\DTOs\BusinessUnit\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\BusinessUnits::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/business-units [operationId: head.by.projectKey.in-store.key={storeKey}.business-units] */
    /**
     * Check if BusinessUnit exists in Store by Query Predicate
     *
     * Checks if one or more BusinessUnits exist for the provided query predicate. Returns a `200` status if any BusinessUnits match the query predicate, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\BusinessUnits $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\BusinessUnits::class)->head($identifier, $query);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/business-units [operationId: post.by.projectKey.in-store.key={storeKey}.business-units] */
    /**
     * Create BusinessUnit in Store
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\BusinessUnits $identifier, \CommercetoolsSDK\DTOs\BusinessUnit\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\Post $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\BusinessUnits::class)->post($identifier, $body, $query);
    }

    /** DELETE /{projectKey}/in-store/key={storeKey}/business-units/{ID} [operationId: delete.by.projectKey.in-store.key={storeKey}.business-units.by.ID] */
    /**
     * Delete BusinessUnit in Store by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\BusinessUnits::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/business-units/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.business-units.by.ID] */
    /**
     * Get BusinessUnit in Store by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\ByID\Get $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\BusinessUnits::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/business-units/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.business-units.by.ID] */
    /**
     * Check if BusinessUnit exists in Store by ID
     *
     * Checks if a BusinessUnit exists with the provided `id`. Returns a `200` status if the BusinessUnit exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\BusinessUnits::class)->headByID($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/business-units/{ID} [operationId: post.by.projectKey.in-store.key={storeKey}.business-units.by.ID] */
    /**
     * Update BusinessUnit in Store by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\ByID $identifier, \CommercetoolsSDK\DTOs\BusinessUnit\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\BusinessUnits\ByID\Post $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\BusinessUnits::class)->postByID($identifier, $body, $query);
    }
}
