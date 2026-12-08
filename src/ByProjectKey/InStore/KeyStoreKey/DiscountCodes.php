<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class DiscountCodes extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/discount-codes [operationId: get.by.projectKey.in-store.key={storeKey}.discount-codes] */
    /**
     * Query DiscountCodes in Store
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\DiscountCodes $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\DiscountCodes\Get $query = null): \CommercetoolsSDK\DTOs\Discount\CodePagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\DiscountCodes::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/discount-codes [operationId: head.by.projectKey.in-store.key={storeKey}.discount-codes] */
    /**
     * Check if DiscountCode exists in Store by Query Predicate
     *
     * Checks if one or more DiscountCodes exist for the provided query predicate in a Store. Returns a `200` status if any DiscountCodes match the query predicate, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\DiscountCodes $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\DiscountCodes\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\DiscountCodes::class)->head($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/discount-codes/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.discount-codes.by.ID] */
    /**
     * Get DiscountCode in Store by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\DiscountCodes\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\DiscountCodes\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Discount\Code
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\DiscountCodes::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/discount-codes/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.discount-codes.by.ID] */
    /**
     * Check if DiscountCode exists in Store by ID
     *
     * Checks if a DiscountCode exists with the provided `id`. Returns a `200` status if the DiscountCode exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\DiscountCodes\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\DiscountCodes::class)->headByID($identifier);
    }
}
