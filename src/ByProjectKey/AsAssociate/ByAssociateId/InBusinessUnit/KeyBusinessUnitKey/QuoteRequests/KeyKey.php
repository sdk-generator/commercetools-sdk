<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests/key={key} [operationId: get.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.quote-requests.key={key}] */
    /**
     * Get QuoteRequest in BusinessUnit by Key as Associate
     *
     * Retrieves a QuoteRequest with the provided `key` in a BusinessUnit.
     * If the QuoteRequest exists in the [Project](ctp:api:type:Project) but does not reference the requested [BusinessUnit](ctp:api:type:BusinessUnit), this method returns an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests/key={key} [operationId: head.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.quote-requests.key={key}] */
    /**
     * Check if QuoteRequest exists in BusinessUnit by Key as Associate
     *
     * Checks if a QuoteRequest exists with the provided `key` in a BusinessUnit. Returns a `200 OK` status if the QuoteRequest exists or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/as-associate/{associateId}/in-business-unit/key={businessUnitKey}/quote-requests/key={key} [operationId: post.by.projectKey.as-associate.by.associateId.in-business-unit.key={businessUnitKey}.quote-requests.key={key}] */
    /**
     * Update QuoteRequest in BusinessUnit by Key as Associate
     *
     * Updates a QuoteRequest in a BusinessUnit using one or more [update actions](/api/projects/quote-requests#update-actions).
     * If the QuoteRequest exists in the [Project](ctp:api:type:Project) but does not reference the requested [BusinessUnit](ctp:api:type:BusinessUnit), this method returns an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\KeyKey $identifier, \CommercetoolsSDK\DTOs\Quote\RequestUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\QuoteRequests\KeyKey::class)->post($identifier, $body, $query);
    }
}
