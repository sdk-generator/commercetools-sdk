<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class QuoteRequests extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/quote-requests [operationId: get.by.projectKey.quote-requests] */
    /**
     * Query QuoteRequests
     *
     * Retrieves all QuoteRequests in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\QuoteRequests\Get $query = null): \CommercetoolsSDK\DTOs\Quote\RequestPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\QuoteRequests::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/quote-requests [operationId: head.by.projectKey.quote-requests] */
    /**
     * Check if QuoteRequest exists by Query Predicate
     *
     * Checks if one or more QuoteRequests exist for the provided query predicate. Returns a `200 OK` status if any QuoteRequests match the query predicate, or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\QuoteRequests\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\QuoteRequests::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/quote-requests [operationId: post.by.projectKey.quote-requests] */
    /**
     * Create QuoteRequest
     *
     * Creates a QuoteRequest in the Project.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Quote\RequestDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\QuoteRequests\Post $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\QuoteRequests::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/quote-requests/{ID} [operationId: delete.by.projectKey.quote-requests.by.ID] */
    /**
     * Delete QuoteRequest by ID
     *
     * Deletes a QuoteRequest in the Project.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\QuoteRequests\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\QuoteRequests\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\QuoteRequests::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/quote-requests/{ID} [operationId: get.by.projectKey.quote-requests.by.ID] */
    /**
     * Get QuoteRequest by ID
     *
     * Retrieves a QuoteRequest with the provided `id`.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\QuoteRequests\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\QuoteRequests\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\QuoteRequests::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/quote-requests/{ID} [operationId: head.by.projectKey.quote-requests.by.ID] */
    /**
     * Check if QuoteRequest exists by ID
     *
     * Checks if a QuoteRequest exists with the provided `id`. Returns a `200 OK` status if the QuoteRequest exists, or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\QuoteRequests\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\QuoteRequests::class)->headByID($identifier);
    }

    /** POST /{projectKey}/quote-requests/{ID} [operationId: post.by.projectKey.quote-requests.by.ID] */
    /**
     * Update QuoteRequest by ID
     *
     * Updates a QuoteRequest in the Project using one or more [update actions](/api/projects/quote-requests#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\QuoteRequests\ByID $identifier, \CommercetoolsSDK\DTOs\Quote\RequestUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\QuoteRequests\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\QuoteRequests::class)->postByID($identifier, $body, $query);
    }
}
