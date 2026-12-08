<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ShippingMethods;

final class MatchingOrderedit extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/shipping-methods/matching-orderedit [operationId: get.by.projectKey.shipping-methods.matching-orderedit] */
    /**
     * Get matching ShippingMethods for an OrderEdit
     *
     * Retrieves the active ShippingMethods that can ship to the provided [Location](ctp:api:type:Location) for an [OrderEdit](ctp:api:type:OrderEdit).
     *
     * Store scoping is evaluated against the Order that results from applying the OrderEdit's staged actions. If the underlying Order belongs to a [Store](ctp:api:type:Store), the results include globally scoped ShippingMethods (those with an empty `stores` field) and ShippingMethods scoped to that Store. If the underlying Order has no Store, only globally scoped ShippingMethods are returned.
     *
     * If a matching ShippingMethod has `isDefault` set to `true`, it is returned as the first item in the array.
     *
     * If the OrderEdit preview cannot be generated, an [EditPreviewFailed](ctp:api:type:EditPreviewFailedError) error is returned.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\MatchingOrderedit\Get $query = null): \CommercetoolsSDK\DTOs\ShippingMethod\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods\MatchingOrderedit::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/shipping-methods/matching-orderedit [operationId: head.by.projectKey.shipping-methods.matching-orderedit] */
    /**
     * Check if matching ShippingMethod exists for an Order Edit
     *
     * Checks if an active ShippingMethod that can ship to the provided [Location](ctp:api:type:Location) exists for the provided [OrderEdit](ctp:api:type:OrderEdit). Returns a `200 OK` status if the ShippingMethod exists or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ShippingMethods\MatchingOrderedit\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ShippingMethods\MatchingOrderedit::class)->head($projectKey, $query);
    }
}
