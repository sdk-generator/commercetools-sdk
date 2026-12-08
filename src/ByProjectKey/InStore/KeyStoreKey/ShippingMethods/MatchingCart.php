<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\ShippingMethods;

final class MatchingCart extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/shipping-methods/matching-cart [operationId: get.by.projectKey.in-store.key={storeKey}.shipping-methods.matching-cart] */
    /**
     * Get matching ShippingMethods for a Cart in a Store
     *
     * Retrieves the active ShippingMethods that can ship to the shipping address of the provided Cart in a [Store](ctp:api:type:Store).
     *
     * The Cart must belong to the Store specified in the path. If no Cart exists for the given `cartId` in the specified Store, either because the Cart does not exist in the Project or because it exists but does not belong to that Store, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     *
     * The results include globally scoped ShippingMethods (those with an empty `stores` field) and ShippingMethods scoped to the Store specified in the path.
     *
     * Each ShippingMethod contains exactly one ShippingRate with the flag `isMatching` set to `true`. This ShippingRate is used when the ShippingMethod is [added to the Cart](ctp:api:type:CartSetShippingMethodAction).
     *
     * If a matching ShippingMethod has `isDefault` set to `true`, it is returned as the first item in the array.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShippingMethods\MatchingCart $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShippingMethods\MatchingCart\Get $query = null): \CommercetoolsSDK\DTOs\ShippingMethod\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShippingMethods\MatchingCart::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/shipping-methods/matching-cart [operationId: head.by.projectKey.in-store.key={storeKey}.shipping-methods.matching-cart] */
    /**
     * Check if matching ShippingMethod exists for a Cart in Store
     *
     * Checks if an active ShippingMethod that can ship to the shipping address of the provided Cart exists in a [Store](ctp:api:type:Store). Returns a `200 OK` status if the ShippingMethod exists or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShippingMethods\MatchingCart $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShippingMethods\MatchingCart\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShippingMethods\MatchingCart::class)->head($identifier, $query);
    }
}
