<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class Orders extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/orders [operationId: get.by.projectKey.in-store.key={storeKey}.orders] */
    /**
     * Query Orders in Store
     *
     * Retrieves Orders in a [Store](ctp:api:type:Store).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Orders $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Orders\Get $query = null): \CommercetoolsSDK\DTOs\Order\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Orders::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/orders [operationId: head.by.projectKey.in-store.key={storeKey}.orders] */
    /**
     * Check if Order exists in Store by Query Predicate
     *
     * Checks if one or more Orders exist for the provided query predicate in a [Store](ctp:api:type:Store). Returns a `200` status if any Orders match the query predicate, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Orders $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Orders\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Orders::class)->head($identifier, $query);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/orders [operationId: post.by.projectKey.in-store.key={storeKey}.orders] */
    /**
     * Create Order in Store
     *
     * Creates an Order from a Cart in a [Store](ctp:api:type:Store).
     * The Cart must have a shipping address set, regardless of the [TaxMode](ctp:api:type:TaxMode).
     *
     * For a Cart with `Platform` [TaxMode](ctp:api:type:TaxMode), the shipping address is used for tax calculation.
     *
     * Creating an Order produces the [OrderCreated](ctp:api:type:OrderCreatedMessage) Message.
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
     * - [InvalidOperation](ctp:api:type:InvalidOperationError)
     * - [MatchingPriceNotFound](ctp:api:type:MatchingPriceNotFoundError)
     * - [MissingTaxRateForCountry](ctp:api:type:MissingTaxRateForCountryError)
     * - [CountryNotConfiguredInStore](ctp:api:type:CountryNotConfiguredInStoreError)
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Orders $identifier, \CommercetoolsSDK\DTOs\Order\FromCartDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Orders\Post $query = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Orders::class)->post($identifier, $body, $query);
    }

    /** DELETE /{projectKey}/in-store/key={storeKey}/orders/{ID} [operationId: delete.by.projectKey.in-store.key={storeKey}.orders.by.ID] */
    /**
     * Delete Order in Store by ID
     *
     * Deletes an Order in a [Store](ctp:api:type:Store).
     * If the Order exists in the Project but does not have a `store` specified, or the `store` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     *
     * Deleting an Order produces the [OrderDeleted](ctp:api:type:OrderDeletedMessage) Message.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Orders\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Orders\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Orders::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/orders/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.orders.by.ID] */
    /**
     * Get Order in Store by ID
     *
     * Retrieves an Order with the provided `id` in a [Store](ctp:api:type:Store).
     * If the Order exists in the Project but does not have a `store` specified, or the `store` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Orders\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Orders\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Orders::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/orders/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.orders.by.ID] */
    /**
     * Check if Order exists in Store by ID
     *
     * Checks if an Order exists with the provided `id` in a [Store](ctp:api:type:Store). Returns a `200` status if the Order exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Orders\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Orders::class)->headByID($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/orders/{ID} [operationId: post.by.projectKey.in-store.key={storeKey}.orders.by.ID] */
    /**
     * Update Order in Store by ID
     *
     * Updates an Order in a [Store](ctp:api:type:Store) using one or more [update actions](/api/projects/orders#update-actions).
     * If the Order exists in the Project but does not have a `store` specified, or the `store` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Orders\ByID $identifier, \CommercetoolsSDK\DTOs\Order\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Orders\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Orders::class)->postByID($identifier, $body, $query);
    }
}
