<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ShippingMethods;

final class MatchingLocation extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/shipping-methods/matching-location [operationId: get.by.projectKey.shipping-methods.matching-location] */
    /**
     * Get matching ShippingMethods for a Location
     *
     * Retrieves the active ShippingMethods that can ship to the provided [Location](ctp:api:type:Location).
     *
     * The following applies:
     *
     * - ShippingMethods that have a `predicate` defined are included in the results, but the predicate is not evaluated because no Cart is available to evaluate it against. Results are therefore a superset of what any given Cart matches, and using [Set ShippingMethod](ctp:api:type:CartSetShippingMethodAction) with a non-matching ShippingMethod fails with an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     * - Store scoping on ShippingMethods is not applied by this endpoint. The results include all active ShippingMethods that match the location regardless of their `stores` field.
     * - If the `currency` parameter is provided, then the ShippingMethods must also have a rate defined in the specified currency.
     * - Each ShippingMethod contains at least one ShippingRate with the flag `isMatching` set to `true`.
     * - If the `currency` parameter is provided, exactly one ShippingRate will contain it.
     * - If a matching ShippingMethod has `isDefault` set to `true`, it is returned as the first item in the array.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\MatchingLocation\Get $query = null): \CommercetoolsSDK\DTOs\ShippingMethod\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods\MatchingLocation::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/shipping-methods/matching-location [operationId: head.by.projectKey.shipping-methods.matching-location] */
    /**
     * Check if matching ShippingMethod exists for a Location
     *
     * Checks if an active ShippingMethod that can ship to the provided [Location](ctp:api:type:Location) exists. Returns a `200 OK` status if the ShippingMethod exists or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\MatchingLocation\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods\MatchingLocation::class)->head($projectKey, $query);
    }
}
