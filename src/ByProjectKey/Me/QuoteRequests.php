<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me;

final class QuoteRequests extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/me/quote-requests [operationId: get.by.projectKey.me.quote-requests] */
    /**
     * Query My QuoteRequests
     *
     * Retrieves all QuoteRequests for the authenticated Customer.
     * Returns a `200 OK` status if successful.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\QuoteRequests\Get $query = null): \CommercetoolsSDK\DTOs\Quote\RequestPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\QuoteRequests::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/me/quote-requests [operationId: head.by.projectKey.me.quote-requests] */
    /**
     * Check if My QuoteRequest exists by Query Predicate
     *
     * Checks if one or more QuoteRequests exist for the provided query predicate for the authenticated Customer.
     * Returns a `200 OK` status if any QuoteRequests match the query predicate, or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\QuoteRequests\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\QuoteRequests::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/me/quote-requests [operationId: post.by.projectKey.me.quote-requests] */
    /**
     * Create My QuoteRequest
     *
     * Creates a QuoteRequest for the authenticated Customer.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\My\QuoteRequestDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\QuoteRequests\Post $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\QuoteRequests::class)->post($projectKey, $body, $query);
    }

    /** GET /{projectKey}/me/quote-requests/{ID} [operationId: get.by.projectKey.me.quote-requests.by.ID] */
    /**
     * Get My QuoteRequest by ID
     *
     * Retrieves a QuoteRequest with the provided `id` for the authenticated Customer.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\QuoteRequests\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\QuoteRequests\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\QuoteRequests::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/me/quote-requests/{ID} [operationId: head.by.projectKey.me.quote-requests.by.ID] */
    /**
     * Check if My QuoteRequest exists by ID
     *
     * Checks if a QuoteRequest exists with the provided `id` for the authenticated Customer.
     * Returns a `200 OK` status if the QuoteRequest exists or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\QuoteRequests\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\QuoteRequests::class)->headByID($identifier);
    }

    /** POST /{projectKey}/me/quote-requests/{ID} [operationId: post.by.projectKey.me.quote-requests.by.ID] */
    /**
     * Update My QuoteRequest by ID
     *
     * Updates a QuoteRequest for the authenticated Customer using one or more [update actions](/api/projects/quote-requests#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\QuoteRequests\ByID $identifier, \CommercetoolsSDK\DTOs\My\QuoteRequestUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\QuoteRequests\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\QuoteRequests::class)->postByID($identifier, $body, $query);
    }
}
