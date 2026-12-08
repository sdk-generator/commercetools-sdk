<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\DiscountCodes;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/discount-codes/key={key} [operationId: get.by.projectKey.in-store.key={storeKey}.discount-codes.key={key}] */
    /**
     * Get DiscountCode in Store by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\DiscountCodes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\DiscountCodes\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Discount\Code
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\DiscountCodes\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/discount-codes/key={key} [operationId: head.by.projectKey.in-store.key={storeKey}.discount-codes.key={key}] */
    /**
     * Check if DiscountCode exists in Store by Key
     *
     * Checks if a DiscountCode exists with the provided `key`. Returns a `200` status if the DiscountCode exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\DiscountCodes\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\DiscountCodes\KeyKey::class)->head($identifier);
    }
}
