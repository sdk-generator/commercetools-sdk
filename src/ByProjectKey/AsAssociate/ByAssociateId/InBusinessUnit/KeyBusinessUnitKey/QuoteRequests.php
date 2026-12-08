<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey;

final class QuoteRequests extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests [operationId: get.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.quote-requests] */
    /**
     * Query QuoteRequests in BusinessUnit as Associate
     *
     * Retrieves all QuoteRequests in a BusinessUnit.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\Get $query = null): \CommercetoolsSDK\DTOs\Quote\RequestPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests [operationId: head.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.quote-requests] */
    /**
     * Check if QuoteRequest exists in BusinessUnit by Query Predicate as Associate
     *
     * Checks if one or more QuoteRequests exist for the provided query predicate in a BusinessUnit. Returns a `200 OK` status if any QuoteRequests match the query predicate, or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests::class)->head($identifier, $query);
    }

    /** POST /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests [operationId: post.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.quote-requests] */
    /**
     * Create QuoteRequest in BusinessUnit as Associate
     *
     * Creates a QuoteRequest in a BusinessUnit.
     * Creating QuoteRequest fails with an [InvalidOperation](ctp:api:type:InvalidOperationError) if the Cart does not reference the same BusinessUnit as the `businessUnitKey` path parameter.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests $identifier, \CommercetoolsSDK\DTOs\Quote\RequestDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\Post $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests::class)->post($identifier, $body, $query);
    }

    /** GET /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests/{ID} [operationId: get.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.quote-requests.by.ID] */
    /**
     * Get QuoteRequest in BusinessUnit by ID as Associate
     *
     * Retrieves a QuoteRequest with the provided `id` in a BusinessUnit.
     * If the QuoteRequest exists in the [Project](ctp:api:type:Project) but does not reference the requested [BusinessUnit](ctp:api:type:BusinessUnit), this method returns an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests/{ID} [operationId: head.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.quote-requests.by.ID] */
    /**
     * Check if QuoteRequest exists in BusinessUnit by ID as Associate
     *
     * Checks if a QuoteRequest exists with the provided `id` in a BusinessUnit. Returns a `200 OK` status if the QuoteRequest exists or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests::class)->headByID($identifier);
    }

    /** POST /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests/{ID} [operationId: post.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.quote-requests.by.ID] */
    /**
     * Update QuoteRequest in BusinessUnit by ID as Associate
     *
     * Updates a QuoteRequest in a BusinessUnit using one or more [update actions](/api/projects/quote-requests#update-actions).
     * If the QuoteRequest exists in the [Project](ctp:api:type:Project) but does not reference the requested [BusinessUnit](ctp:api:type:BusinessUnit), this method returns an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\ByID $identifier, \CommercetoolsSDK\DTOs\Quote\RequestUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests::class)->postByID($identifier, $body, $query);
    }
}
