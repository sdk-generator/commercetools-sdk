<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class StagedQuotes extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/staged-quotes [operationId: get.by.projectKey.staged-quotes] */
    /**
     * Query StagedQuotes
     *
     * Retrieves all StagedQuotes in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StagedQuotes\Get $query = null): \CommercetoolsSDK\DTOs\StagedQuotePagedQueryResponse
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StagedQuotes::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/staged-quotes [operationId: head.by.projectKey.staged-quotes] */
    /**
     * Check if StagedQuote exists by Query Predicate
     *
     * Checks if one or more StagedQuotes exist for the provided query predicate. Returns a `200 OK` status if any StagedQuotes match the query predicate or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StagedQuotes\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StagedQuotes::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/staged-quotes [operationId: post.by.projectKey.staged-quotes] */
    /**
     * Create StagedQuote
     *
     * Creates a StagedQuote in the Project.
     *
     * - [InvalidOperation](ctp:api:type:InvalidOperationError) is returned in several cases, including the following:
     *     - The referenced Shipping Method is not active.
     *     - The referenced Shipping Method is scoped to a Store that differs from the Store referenced by the [Quote Request](ctp:api:type:QuoteRequest).
     *     - The referenced Shipping Method is scoped to a Store, but the [Quote Request](ctp:api:type:QuoteRequest) does not belong to a Store.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\StagedQuoteDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StagedQuotes\Post $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StagedQuotes::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/staged-quotes/{ID} [operationId: delete.by.projectKey.staged-quotes.by.ID] */
    /**
     * Delete StagedQuote by ID
     *
     * Deletes a StagedQuote in the Project.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\StagedQuotes\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StagedQuotes\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StagedQuotes::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/staged-quotes/{ID} [operationId: get.by.projectKey.staged-quotes.by.ID] */
    /**
     * Get StagedQuote by ID
     *
     * Retrieves a StagedQuote with the provided `id`.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\StagedQuotes\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StagedQuotes\ByID\Get $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StagedQuotes::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/staged-quotes/{ID} [operationId: head.by.projectKey.staged-quotes.by.ID] */
    /**
     * Check if StagedQuote exists by ID
     *
     * Checks if a StagedQuote exists with the provided `id`. Returns a `200 OK` status if the StagedQuote exists, or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\StagedQuotes\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StagedQuotes::class)->headByID($identifier);
    }

    /** POST /{projectKey}/staged-quotes/{ID} [operationId: post.by.projectKey.staged-quotes.by.ID] */
    /**
     * Update StagedQuote by ID
     *
     * Updates a StagedQuote in the Project using one or more [update actions](/api/projects/staged-quotes#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\StagedQuotes\ByID $identifier, \CommercetoolsSDK\DTOs\StagedQuoteUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StagedQuotes\ByID\Post $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StagedQuotes::class)->postByID($identifier, $body, $query);
    }
}
