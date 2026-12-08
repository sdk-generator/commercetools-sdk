<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class StagedQuotes extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/staged-quotes [operationId: get.by.projectKey.in-store.key={storeKey}.staged-quotes] */
    /**
     * Query StagedQuotes in Store
     *
     * Retrieves StagedQuotes in a [Store](ctp:api:type:Store).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\Get $query = null): \CommercetoolsSDK\DTOs\StagedQuotePagedQueryResponse
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\StagedQuotes::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/staged-quotes [operationId: head.by.projectKey.in-store.key={storeKey}.staged-quotes] */
    /**
     * Check if StagedQuote exists in Store by Query Predicate
     *
     * Checks if one or more StagedQuotes exist for the provided query predicate in a [Store](ctp:api:type:Store). Returns a `200` status if any StagedQuotes match the query predicate, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\StagedQuotes::class)->head($identifier, $query);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/staged-quotes [operationId: post.by.projectKey.in-store.key={storeKey}.staged-quotes] */
    /**
     * Create StagedQuote in Store
     *
     * Creates a StagedQuote in a [Store](ctp:api:type:Store).
     *
     * - [InvalidOperation](ctp:api:type:InvalidOperationError) is returned in several cases, including the following:
     *     - The referenced Shipping Method is not active.
     *     - The referenced Shipping Method is scoped to a Store that differs from the Store referenced by the [Quote Request](ctp:api:type:QuoteRequest).
     *     - The referenced Shipping Method is scoped to a Store, but the [Quote Request](ctp:api:type:QuoteRequest) does not belong to a Store.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes $identifier, \CommercetoolsSDK\DTOs\StagedQuoteDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\Post $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\StagedQuotes::class)->post($identifier, $body, $query);
    }

    /** DELETE /{projectKey}/in-store/key={storeKey}/staged-quotes/{ID} [operationId: delete.by.projectKey.in-store.key={storeKey}.staged-quotes.by.ID] */
    /**
     * Delete StagedQuote in Store by ID
     *
     * Deletes a StagedQuote in a [Store](ctp:api:type:Store).
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\StagedQuotes::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/staged-quotes/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.staged-quotes.by.ID] */
    /**
     * Get StagedQuote in Store by ID
     *
     * Retrieves a StagedQuote with the provided `id` in a [Store](ctp:api:type:Store).
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID\Get $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\StagedQuotes::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/staged-quotes/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.staged-quotes.by.ID] */
    /**
     * Check if StagedQuote exists in Store by ID
     *
     * Checks if a StagedQuote exists with the provided `id` in a [Store](ctp:api:type:Store). Returns a `200` status if the StagedQuote exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\StagedQuotes::class)->headByID($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/staged-quotes/{ID} [operationId: post.by.projectKey.in-store.key={storeKey}.staged-quotes.by.ID] */
    /**
     * Update StagedQuote in Store by ID
     *
     * Updates a StagedQuote in a [Store](ctp:api:type:Store).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID $identifier, \CommercetoolsSDK\DTOs\StagedQuoteUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID\Post $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\StagedQuotes::class)->postByID($identifier, $body, $query);
    }
}
