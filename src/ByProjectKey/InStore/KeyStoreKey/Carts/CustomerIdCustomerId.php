<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Carts;

final class CustomerIdCustomerId extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/carts/customer-id={customerId} [operationId: get.by.projectKey.in-store.key={storeKey}.carts.customer-id={customerId}] */
    /**
     * Get Cart in Store by Customer ID
     *
     * Retrieves the most recently modified [active Cart](ctp:api:type:CartState) of a Customer with [CartOrigin](ctp:api:type:CartOrigin) `Customer`. If no active Cart exists, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     *
     * If the Cart exists in the Project but does not have a `store` specified, or the `store` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     *
     * To ensure the Cart is up-to-date with current values (such as Prices and Discounts), use the [Recalculate](ctp:api:type:CartRecalculateAction) update action.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Carts\CustomerIdCustomerId $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Carts\CustomerIdCustomerId\Get $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Carts\CustomerIdCustomerId::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/carts/customer-id={customerId} [operationId: head.by.projectKey.in-store.key={storeKey}.carts.customer-id={customerId}] */
    /**
     * Check if Cart exists in Store by Customer ID
     *
     * Checks if one or more Carts exist for a Customer in a [Store](ctp:api:type:Store). Returns a `200` status if the Cart exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Carts\CustomerIdCustomerId $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Carts\CustomerIdCustomerId::class)->head($identifier);
    }
}
