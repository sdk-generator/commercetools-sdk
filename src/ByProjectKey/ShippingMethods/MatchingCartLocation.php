<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ShippingMethods;

final class MatchingCartLocation extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/shipping-methods/matching-cart-location [operationId: get.by.projectKey.shipping-methods.matching-cart-location] */
    /**
     * Get matching ShippingMethods for a Cart and Location
     *
     * Retrieves the active ShippingMethods that can ship to the provided [Location](ctp:api:type:Location)
     * with a `predicate` that matches the provided Cart.
     *
     * If the Cart belongs to a [Store](ctp:api:type:Store), the results include globally scoped ShippingMethods (those with an empty `stores` field) and ShippingMethods scoped to that Store. If the Cart has no Store, only globally scoped ShippingMethods are returned.
     *
     * Each ShippingMethod contains exactly one ShippingRate with the flag `isMatching` set to `true`. This ShippingRate is used when the ShippingMethod is [added to the Cart](ctp:api:type:CartSetShippingMethodAction).
     *
     * If a matching ShippingMethod has `isDefault` set to `true`, it is returned as the first item in the array.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\MatchingCartLocation\Get $query = null): \CommercetoolsSDK\DTOs\ShippingMethod\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods\MatchingCartLocation::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/shipping-methods/matching-cart-location [operationId: head.by.projectKey.shipping-methods.matching-cart-location] */
    /**
     * Check if matching ShippingMethod exists for a Cart and Location
     *
     * Checks if an active ShippingMethod that can ship to the provided [Location](ctp:api:type:Location) exists for the provided Cart. Returns a `200 OK` status if the ShippingMethod exists or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\MatchingCartLocation\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods\MatchingCartLocation::class)->head($projectKey, $query);
    }
}
