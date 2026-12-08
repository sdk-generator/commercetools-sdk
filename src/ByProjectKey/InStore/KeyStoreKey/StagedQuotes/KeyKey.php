<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\StagedQuotes;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/in-store/key={storeKey}/staged-quotes/key={key} [operationId: delete.by.projectKey.in-store.key={storeKey}.staged-quotes.key={key}] */
    /**
     * Delete StagedQuote in Store by Key
     *
     * Deletes a StagedQuote in a [Store](ctp:api:type:Store).
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/staged-quotes/key={key} [operationId: get.by.projectKey.in-store.key={storeKey}.staged-quotes.key={key}] */
    /**
     * Get StagedQuote in Store by Key
     *
     * Retrieves a StagedQuote with the provided `key` in a [Store](ctp:api:type:Store).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/staged-quotes/key={key} [operationId: head.by.projectKey.in-store.key={storeKey}.staged-quotes.key={key}] */
    /**
     * Check if StagedQuote exists in Store by Key
     *
     * Checks if a StagedQuote exists with the provided `key` in a [Store](ctp:api:type:Store). Returns a `200` status if the StagedQuote exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/staged-quotes/key={key} [operationId: post.by.projectKey.in-store.key={storeKey}.staged-quotes.key={key}] */
    /**
     * Update StagedQuote in Store by Key
     *
     * Updates a StagedQuote in a [Store](ctp:api:type:Store).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey $identifier, \CommercetoolsSDK\DTOs\StagedQuoteUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey::class)->post($identifier, $body, $query);
    }
}
