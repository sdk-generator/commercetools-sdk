<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Carts;

final class CustomerIdCustomerId extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/carts/customer-id={customerId} [operationId: get.by.projectKey.carts.customer-id={customerId}] */
    /**
     * Get Cart by Customer ID
     *
     * Retrieves the most recently modified active Cart of a Customer with [CartOrigin](ctp:api:type:CartOrigin) `Customer`. If no active Cart exists, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     *
     * To ensure the Cart is up-to-date with current values (such as Prices and Discounts), use the [Recalculate](ctp:api:type:CartRecalculateAction) update action.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Carts\CustomerIdCustomerId $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Carts\CustomerIdCustomerId\Get $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Carts\CustomerIdCustomerId::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/carts/customer-id={customerId} [operationId: head.by.projectKey.carts.customer-id={customerId}] */
    /**
     * Check if Cart exists by Customer ID
     *
     * Checks if a Cart exists for a Customer. Returns a `200` status if the Cart exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Carts\CustomerIdCustomerId $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Carts\CustomerIdCustomerId::class)->head($identifier);
    }
}
