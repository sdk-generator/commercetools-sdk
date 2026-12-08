<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Orders;

final class Quotes extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/orders/quotes [operationId: post.by.projectKey.orders.quotes] */
    /**
     * Create Order from Quote
     *
     * Creates an Order from a Quote. The referenced Quote must have the `Pending` [state](ctp:api:type:QuoteState) and must be valid (not past the `validTo` date); otherwise, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     *
     * Produces the [OrderCreated](ctp:api:type:OrderCreatedMessage) Message.
     *
     * Specific Error Codes:
     *
     * - [CountryNotConfiguredInStore](ctp:api:type:CountryNotConfiguredInStoreError)
     * - [InvalidItemShippingDetails](ctp:api:type:InvalidItemShippingDetailsError)
     * - [InvalidOperation](ctp:api:type:InvalidOperationError) is returned in several cases, including the following:
     *     - The referenced Shipping Method is not active.
     *     - The referenced Shipping Method is scoped to a Store that differs from the Store referenced by the [Quote](ctp:api:type:Quote).
     *     - The referenced Shipping Method is scoped to a Store, but the [Quote](ctp:api:type:Quote) does not belong to a Store.
     * - [OutOfStock](ctp:api:type:OutOfStockError)
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Order\FromQuoteDraft $body): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Orders\Quotes::class)->post($projectKey, $body);
    }
}
