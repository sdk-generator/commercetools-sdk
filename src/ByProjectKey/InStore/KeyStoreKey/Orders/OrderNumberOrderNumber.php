<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Orders;

final class OrderNumberOrderNumber extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/in-store/key={storeKey}/orders/order-number={orderNumber} [operationId: delete.by.projectKey.in-store.key={storeKey}.orders.order-number={orderNumber}] */
    /**
     * Delete Order in Store by OrderNumber
     *
     * Deletes an Order in a [Store](ctp:api:type:Store).
     * If the Order exists in the Project but does not have a `store` specified, or the `store` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     *
     * Deleting an Order produces the [OrderDeleted](ctp:api:type:OrderDeletedMessage) Message.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Orders\OrderNumberOrderNumber $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Orders\OrderNumberOrderNumber\Delete $query = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Orders\OrderNumberOrderNumber::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/orders/order-number={orderNumber} [operationId: get.by.projectKey.in-store.key={storeKey}.orders.order-number={orderNumber}] */
    /**
     * Get Order in Store by OrderNumber
     *
     * Retrieves an Order with the provided `orderNumber` in a [Store](ctp:api:type:Store).
     * If the Order exists in the Project but does not have a `store` specified, or the `store` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Orders\OrderNumberOrderNumber $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Orders\OrderNumberOrderNumber\Get $query = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Orders\OrderNumberOrderNumber::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/orders/order-number={orderNumber} [operationId: head.by.projectKey.in-store.key={storeKey}.orders.order-number={orderNumber}] */
    /**
     * Check if Order exists in Store by OrderNumber
     *
     * Checks if an Order exists with the provided `orderNumber` in a [Store](ctp:api:type:Store). Returns a `200` status if the Order exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Orders\OrderNumberOrderNumber $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Orders\OrderNumberOrderNumber::class)->head($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/orders/order-number={orderNumber} [operationId: post.by.projectKey.in-store.key={storeKey}.orders.order-number={orderNumber}] */
    /**
     * Update Order in Store by OrderNumber
     *
     * Updates an Order in a [Store](ctp:api:type:Store) using one or more [update actions](/api/projects/orders#update-actions).
     * If the Order exists in the Project but does not have a `store` specified, or the `store` field references a different Store, this method returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Orders\OrderNumberOrderNumber $identifier, \CommercetoolsSDK\DTOs\Order\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Orders\OrderNumberOrderNumber\Post $query = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Orders\OrderNumberOrderNumber::class)->post($identifier, $body, $query);
    }
}
