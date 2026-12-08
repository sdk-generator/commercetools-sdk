<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Quotes;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/in-store/key={storeKey}/quotes/key={key} [operationId: delete.by.projectKey.in-store.key={storeKey}.quotes.key={key}] */
    /**
     * Delete Quote in Store by Key
     *
     * Deletes a Quote in a [Store](ctp:api:type:Store).
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Quotes\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Quotes\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/quotes/key={key} [operationId: get.by.projectKey.in-store.key={storeKey}.quotes.key={key}] */
    /**
     * Get Quote in Store by Key
     *
     * Retrieves a Quote with the provided `key` in a [Store](ctp:api:type:Store).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Quotes\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Quotes\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/quotes/key={key} [operationId: head.by.projectKey.in-store.key={storeKey}.quotes.key={key}] */
    /**
     * Check if Quote exists in Store by Key
     *
     * Checks if a Quote exists with the provided `key` in a [Store](ctp:api:type:Store). Returns a `200` status if the Quote exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Quotes\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/quotes/key={key} [operationId: post.by.projectKey.in-store.key={storeKey}.quotes.key={key}] */
    /**
     * Update Quote in Store by Key
     *
     * Updates a Quote in a [Store](ctp:api:type:Store).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Quotes\KeyKey $identifier, \CommercetoolsSDK\DTOs\Quote\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Quotes\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Quotes\KeyKey::class)->post($identifier, $body, $query);
    }
}
