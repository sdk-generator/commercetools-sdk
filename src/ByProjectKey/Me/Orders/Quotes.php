<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me\Orders;

final class Quotes extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/me/orders/quotes [operationId: post.by.projectKey.me.orders.quotes] */
    /**
     * Create My Order from Quote
     *
     * Creates an Order from a [Quote](ctp:api:type:Quote) for the authenticated Customer. To create [B2B Orders](/business-units-and-associates-overview#b2b-resources), the Customer must have the `CreateMyOrdersFromMyQuotes` [Permission](ctp:api:type:Permission).
     *
     * The referenced Quote must have the `Pending` [state](ctp:api:type:QuoteState) and must be valid (not past the `validTo` date); otherwise, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     *
     * Produces the [OrderCreated](ctp:api:type:OrderCreatedMessage) Message.
     *
     * Specific Error Codes:
     *
     * - [OutOfStock](ctp:api:type:OutOfStockError)
     * - [InvalidItemShippingDetails](ctp:api:type:InvalidItemShippingDetailsError)
     * - [CountryNotConfiguredInStore](ctp:api:type:CountryNotConfiguredInStoreError)
     * - [AssociateMissingPermission](ctp:api:type:AssociateMissingPermissionError)
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\My\OrderFromQuoteDraft $body): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Orders\Quotes::class)->post($projectKey, $body);
    }
}
