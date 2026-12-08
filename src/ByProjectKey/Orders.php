<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Orders extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/orders [operationId: get.by.projectKey.orders] */
    /**
     * Query Orders
     *
     * Retrieves Orders in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Orders\Get $query = null): \CommercetoolsSDK\DTOs\Order\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/orders [operationId: head.by.projectKey.orders] */
    /**
     * Check if Order exists by Query Predicate
     *
     * Checks if one or more Orders exist for the provided query predicate. Returns a `200` status if any Orders match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Orders\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/orders [operationId: post.by.projectKey.orders] */
    /**
     * Create Order
     *
     * Creates an Order from a Cart.
     *
     * The Cart must have a shipping address set, regardless of the [TaxMode](ctp:api:type:TaxMode).
     *
     * For a Cart with `Platform` [TaxMode](ctp:api:type:TaxMode), the shipping address is used for tax calculation.
     *
     * Creating an Order produces the [OrderCreated](ctp:api:type:OrderCreatedMessage) Message. If the Order is created from a Recurring Order schedule, the [OrderCreatedFromRecurringOrder](ctp:api:type:OrderCreatedFromRecurringOrderMessage) Message is generated instead of the [OrderCreated](ctp:api:type:OrderCreatedMessage) Message.
     *
     * If a server-side problem occurs, indicated by a 500 Internal Server Error HTTP response, the Order creation may still successfully complete after the error is returned.
     * If you receive this error, you should verify the status of the Order by querying a unique identifier supplied during the creation request, such as the Order number.
     *
     * Specific Error Codes:
     *
     * - [OutOfStock](ctp:api:type:OutOfStockError)
     * - [PriceChanged](ctp:api:type:PriceChangedError)
     * - [DiscountCodeNonApplicable](ctp:api:type:DiscountCodeNonApplicableError)
     * - [ShippingMethodDoesNotMatchCart](ctp:api:type:ShippingMethodDoesNotMatchCartError)
     * - [InvalidItemShippingDetails](ctp:api:type:InvalidItemShippingDetailsError)
     * - [InvalidOperation](ctp:api:type:InvalidOperationError) is returned in several cases, including the following:
     *     - The referenced Shipping Method is not active.
     *     - The referenced Shipping Method is scoped to a Store that differs from the Cart's Store.
     *     - The referenced Shipping Method is scoped to a Store, but the Cart does not belong to a Store.
     * - [MatchingPriceNotFound](ctp:api:type:MatchingPriceNotFoundError)
     * - [MissingTaxRateForCountry](ctp:api:type:MissingTaxRateForCountryError)
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Order\FromCartDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Orders\Post $query = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/orders/{ID} [operationId: delete.by.projectKey.orders.by.ID] */
    /**
     * Delete Order by ID
     *
     * Deletes an Order in the Project.
     * Deleting an Order produces the [OrderDeleted](ctp:api:type:OrderDeletedMessage) Message.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Orders\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/orders/{ID} [operationId: get.by.projectKey.orders.by.ID] */
    /**
     * Get Order by ID
     *
     * Retrieves an Order with the provided `id`.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Orders\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/orders/{ID} [operationId: head.by.projectKey.orders.by.ID] */
    /**
     * Check if Order exists by ID
     *
     * Checks if an Order exists with the provided `id`. Returns a `200` status if the Order exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders::class)->headByID($identifier);
    }

    /** POST /{projectKey}/orders/{ID} [operationId: post.by.projectKey.orders.by.ID] */
    /**
     * Update Order by ID
     *
     * Updates an Order in the Project using one or more [update actions](/api/projects/orders#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\ByID $identifier, \CommercetoolsSDK\DTOs\Order\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Orders\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders::class)->postByID($identifier, $body, $query);
    }
}
