<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey;

final class Orders extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders [operationId: get.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.orders] */
    /**
     * Query Orders in BusinessUnit as Associate
     *
     * Retrieves Orders in a [BusinessUnit](ctp:api:type:BusinessUnit).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders\Get $query = null): \CommercetoolsSDK\DTOs\Order\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders [operationId: head.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.orders] */
    /**
     * Check if Order exists in BusinessUnit by Query Predicate as Associate
     *
     * Checks if one or more Orders exist with provided query predicate in a [BusinessUnit](ctp:api:type:BusinessUnit). Returns a `200` status if any Orders match the query predicate, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders::class)->head($identifier, $query);
    }

    /** POST /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders [operationId: post.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.orders] */
    /**
     * Create Order in BusinessUnit from Cart as Associate
     *
     * Creates an Order from a [Cart](ctp:api:type:Cart) in a [BusinessUnit](ctp:api:type:BusinessUnit).
     *
     * The Cart must have a shipping address set, regardless of the [TaxMode](ctp:api:type:TaxMode).
     *
     * For a Cart with `Platform` [TaxMode](ctp:api:type:TaxMode), the shipping address is used for tax calculation.
     *
     * If the Cart does not reference the same BusinessUnit as the `businessUnitKey` path parameter, an [InvalidOperation](ctp:api:type:InvalidOperationError) is returned.
     *
     * Specific Error Codes:
     *
     * - [DiscountCodeNonApplicable](ctp:api:type:DiscountCodeNonApplicableError)
     * - [InvalidItemShippingDetails](ctp:api:type:InvalidItemShippingDetailsError)
     * - [OutOfStock](ctp:api:type:OutOfStockError)
     * - [PriceChanged](ctp:api:type:PriceChangedError)
     * - [ShippingMethodDoesNotMatchCart](ctp:api:type:ShippingMethodDoesNotMatchCartError)
     * - [MatchingPriceNotFound](ctp:api:type:MatchingPriceNotFoundError)
     * - [MissingTaxRateForCountry](ctp:api:type:MissingTaxRateForCountryError)
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders $identifier, \CommercetoolsSDK\DTOs\Order\FromCartDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders\Post $query = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders::class)->post($identifier, $body, $query);
    }

    /** GET /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders/{ID} [operationId: get.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.orders.by.ID] */
    /**
     * Get Order in BusinessUnit by ID as Associate
     *
     * Retrieves an Order with the provided `id` in a [BusinessUnit](ctp:api:type:BusinessUnit).
     * If the Order exists in the [Project](ctp:api:type:Project) but does not reference the requested Business Unit, this method returns an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders/{ID} [operationId: head.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.orders.by.ID] */
    /**
     * Check if Order exists in BusinessUnit by ID as Associate
     *
     * Checks if an Order exists with the provided `id` in a [BusinessUnit](ctp:api:type:BusinessUnit). Returns a `200` status if the Order exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders::class)->headByID($identifier);
    }

    /** POST /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/orders/{ID} [operationId: post.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.orders.by.ID] */
    /**
     * Update Order in BusinessUnit by ID as Associate
     *
     * Updates an Order in a [BusinessUnit](ctp:api:type:BusinessUnit) using one or more [update actions](/api/projects/orders#update-actions).
     * If the Order exists in the [Project](ctp:api:type:Project) but does not reference the requested Business Unit, this method returns an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders\ByID $identifier, \CommercetoolsSDK\DTOs\Order\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Order
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders::class)->postByID($identifier, $body, $query);
    }
}
