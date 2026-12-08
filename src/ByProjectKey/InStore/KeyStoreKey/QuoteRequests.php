<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class QuoteRequests extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/quote-requests [operationId: get.by.projectKey.in-store.key={storeKey}.quote-requests] */
    /**
     * Query QuoteRequests in Store
     *
     * Retrieves QuoteRequests in a [Store](ctp:api:type:Store).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\Get $query = null): \CommercetoolsSDK\DTOs\Quote\RequestPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\QuoteRequests::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/quote-requests [operationId: head.by.projectKey.in-store.key={storeKey}.quote-requests] */
    /**
     * Check if QuoteRequest exists in Store by Query Predicate
     *
     * Checks if one or more QuoteRequests exist for the provided query predicate in a [Store](ctp:api:type:Store). Returns a `200` status if any QuoteRequests match the query predicate, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\QuoteRequests::class)->head($identifier, $query);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/quote-requests [operationId: post.by.projectKey.in-store.key={storeKey}.quote-requests] */
    /**
     * Create QuoteRequest in Store
     *
     * Creates a QuoteRequest in a [Store](ctp:api:type:Store).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests $identifier, \CommercetoolsSDK\DTOs\Quote\RequestDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\Post $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\QuoteRequests::class)->post($identifier, $body, $query);
    }

    /** DELETE /{projectKey}/in-store/key={storeKey}/quote-requests/{ID} [operationId: delete.by.projectKey.in-store.key={storeKey}.quote-requests.by.ID] */
    /**
     * Delete QuoteRequest in Store by ID
     *
     * Deletes a QuoteRequest in a [Store](ctp:api:type:Store).
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\QuoteRequests::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/quote-requests/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.quote-requests.by.ID] */
    /**
     * Get QuoteRequest in Store by ID
     *
     * Retrieves a QuoteRequest with the provided `id` in a [Store](ctp:api:type:Store).
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\QuoteRequests::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/quote-requests/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.quote-requests.by.ID] */
    /**
     * Check if QuoteRequest exists in Store by ID
     *
     * Checks if a QuoteRequest exists with the provided `id` in a [Store](ctp:api:type:Store). Returns a `200` status if the QuoteRequest exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\QuoteRequests::class)->headByID($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/quote-requests/{ID} [operationId: post.by.projectKey.in-store.key={storeKey}.quote-requests.by.ID] */
    /**
     * Update QuoteRequest in Store by ID
     *
     * Updates a QuoteRequest in a [Store](ctp:api:type:Store).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\ByID $identifier, \CommercetoolsSDK\DTOs\Quote\RequestUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\QuoteRequests\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Quote\Request
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\QuoteRequests::class)->postByID($identifier, $body, $query);
    }
}
