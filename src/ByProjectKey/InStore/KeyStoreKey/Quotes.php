<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class Quotes extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/quotes [operationId: get.by.projectKey.in-store.key={storeKey}.quotes] */
    /**
     * Query Quotes in Store
     *
     * Retrieves Quotes in a [Store](ctp:api:type:Store).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Quotes\Get $query = null): \CommercetoolsSDK\DTOs\Quote\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Quotes::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/quotes [operationId: head.by.projectKey.in-store.key={storeKey}.quotes] */
    /**
     * Check if Quote exists in Store by Query Predicate
     *
     * Checks if one or more Quotes exist for the provided query predicate in a [Store](ctp:api:type:Store). Returns a `200` status if any Quotes match the query predicate, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Quotes\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Quotes::class)->head($identifier, $query);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/quotes [operationId: post.by.projectKey.in-store.key={storeKey}.quotes] */
    /**
     * Create Quote in Store
     *
     * Creates a Quote in a [Store](ctp:api:type:Store).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes $identifier, \CommercetoolsSDK\DTOs\Quote\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Quotes\Post $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Quotes::class)->post($identifier, $body, $query);
    }

    /** DELETE /{projectKey}/in-store/key={storeKey}/quotes/{ID} [operationId: delete.by.projectKey.in-store.key={storeKey}.quotes.by.ID] */
    /**
     * Delete Quote in Store by ID
     *
     * Deletes a Quote in a [Store](ctp:api:type:Store).
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Quotes\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Quotes::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/quotes/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.quotes.by.ID] */
    /**
     * Get Quote in Store by ID
     *
     * Retrieves a Quote with the provided `id` in a [Store](ctp:api:type:Store).
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Quotes\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Quotes::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/quotes/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.quotes.by.ID] */
    /**
     * Check if Quote exists in Store by ID
     *
     * Checks if a Quote exists with the provided `id` in a [Store](ctp:api:type:Store). Returns a `200` status if the Quote exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Quotes::class)->headByID($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/quotes/{ID} [operationId: post.by.projectKey.in-store.key={storeKey}.quotes.by.ID] */
    /**
     * Update Quote in Store by ID
     *
     * Updates a Quote in a [Store](ctp:api:type:Store).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes\ByID $identifier, \CommercetoolsSDK\DTOs\Quote\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Quotes\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Quotes::class)->postByID($identifier, $body, $query);
    }
}
