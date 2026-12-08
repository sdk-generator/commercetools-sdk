<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me\Carts;

final class Replicate extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/me/carts/replicate [operationId: post.by.projectKey.me.carts.replicate] */
    /**
     * Replicate My Cart
     *
     * Creates a new Cart by replicating an existing Cart or Order of the authenticated Customer.
     * This can be useful in cases where a customer wants to cancel a recent order to make some changes or reorder a previous order.
     *
     * The replicated Cart preserves Customer information, Line Items and Custom Line Items, Custom Fields, Discount Codes, and other settings of the Cart or Order.
     * If the Line Items become invalid, for example, due to removed Products or Prices, they are removed from the new Cart.
     * If the Customer switches to another Customer Group, the new Cart is updated with the new value.
     * It has up-to-date Tax Rates, Prices, and Line Item product data and is in `Active` [CartState](ctp:api:type:CartState).
     *
     * The new Cart does not contain Payments or Deliveries. The [State](ctp:api:type:ItemState) of Line Items and Custom Line Items is reset to `initial`.
     *
     * If the Cart or Order to be replicated does not belong to the authenticated Customer, the API returns a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error
     *
     * Specific Error Codes:
     *
     * - [MatchingPriceNotFound](ctp:api:type:MatchingPriceNotFoundError)
     * - [MissingTaxRateForCountry](ctp:api:type:MissingTaxRateForCountryError)
     * - [InvalidOperation](ctp:api:type:InvalidOperationError) is returned in several cases, including the following:
     *     - The referenced Shipping Method is not active.
     *     - The referenced Shipping Method is scoped to a Store that differs from the Cart's Store.
     *     - The referenced Shipping Method is scoped to a Store, but the Cart does not belong to a Store.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\ReplicaMyCartDraft $body): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Carts\Replicate::class)->post($projectKey, $body);
    }
}
