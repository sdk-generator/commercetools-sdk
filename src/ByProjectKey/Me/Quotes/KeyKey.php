<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me\Quotes;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/me/quotes/key={key} [operationId: get.by.projectKey.me.quotes.key={key}] */
    /**
     * Get My Quote by Key
     *
     * Retrieves a Quote with the provided `key` for the authenticated Customer.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Quotes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Quotes\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Quotes\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/me/quotes/key={key} [operationId: head.by.projectKey.me.quotes.key={key}] */
    /**
     * Check if My Quote exists by Key
     *
     * Checks if a Quote exists with the provided `key` for the authenticated Customer.
     * Returns a `200 OK` status if the Quote exists or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Quotes\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Quotes\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/me/quotes/key={key} [operationId: post.by.projectKey.me.quotes.key={key}] */
    /**
     * Update My Quote by Key
     *
     * Updates a Quote for the authenticated Customer using one or more [update actions](/api/projects/quotes#update-actions).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Quotes\KeyKey $identifier, \CommercetoolsSDK\DTOs\My\QuoteUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Quotes\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Quotes\KeyKey::class)->post($identifier, $body, $query);
    }
}
