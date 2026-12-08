<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey;

final class Carts extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts [operationId: get.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.carts] */
    /**
     * Query Carts in BusinessUnit as Associate
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\Get $query = null): \CommercetoolsSDK\DTOs\Cart\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts [operationId: head.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.carts] */
    /**
     * Check if Cart exists in BusinessUnit by Query Predicate as Associate
     *
     * Checks if one or more Carts exist for the provided query predicate. Returns a `200` status if any Carts match the query predicate, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts::class)->head($identifier, $query);
    }

    /** POST /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts [operationId: post.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.carts] */
    /**
     * Create Cart in BusinessUnit as Associate
     *
     * Creates a Cart in the [BusinessUnit](ctp:api:type:BusinessUnit) referenced by `businessUnitKey`. As such, the `businessUnit` field on [CartDraft](ctp:api:type:CartDraft) is ignored for this request.
     *
     * Specific Error Codes:
     *
     * - [DiscountCodeNonApplicable](ctp:api:type:DiscountCodeNonApplicableError)
     * - [InvalidItemShippingDetails](ctp:api:type:InvalidItemShippingDetailsError)
     * - [MatchingPriceNotFound](ctp:api:type:MatchingPriceNotFoundError)
     * - [MissingTaxRateForCountry](ctp:api:type:MissingTaxRateForCountryError)
     * - [InvalidOperation](ctp:api:type:InvalidOperationError) is returned in several cases, including the following:
     *     - The referenced Shipping Method has a predicate that does not match the Cart.
     *     - The referenced Shipping Method is not active.
     *     - The referenced Shipping Method is scoped to a Store that differs from the Cart's Store.
     *     - The referenced Shipping Method is scoped to a Store, but the Cart does not belong to a Store.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts $identifier, \CommercetoolsSDK\DTOs\Cart\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\Post $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts::class)->post($identifier, $body, $query);
    }

    /** DELETE /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/{ID} [operationId: delete.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.carts.by.ID] */
    /**
     * Delete Cart in BusinessUnit by ID as Associate
     *
     * If the Cart exists in the [Project](ctp:api:type:Project) but does not reference the requested [BusinessUnit](ctp:api:type:BusinessUnit), this method returns an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/{ID} [operationId: get.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.carts.by.ID] */
    /**
     * Get Cart in BusinessUnit by ID as Associate
     *
     * If the Cart exists in the [Project](ctp:api:type:Project) but does not reference the requested [BusinessUnit](ctp:api:type:BusinessUnit), this method returns an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/{ID} [operationId: head.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.carts.by.ID] */
    /**
     * Check if Cart exists in BusinessUnit by ID as Associate
     *
     * Checks if a Cart exists with the provided `id`. Returns a `200` status if the Cart exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts::class)->headByID($identifier);
    }

    /** POST /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/carts/{ID} [operationId: post.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.carts.by.ID] */
    /**
     * Update Cart in BusinessUnit by ID as Associate
     *
     * If the Cart exists in the [Project](ctp:api:type:Project) but does not reference the requested [BusinessUnit](ctp:api:type:BusinessUnit), this method returns an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\ByID $identifier, \CommercetoolsSDK\DTOs\Cart\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Cart
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Carts::class)->postByID($identifier, $body, $query);
    }
}
