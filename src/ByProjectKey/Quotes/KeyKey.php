<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Quotes;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/quotes/key={key} [operationId: delete.by.projectKey.quotes.key={key}] */
    /**
     * Delete Quote by Key
     *
     * Deletes a Quote in the Project.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Quotes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Quotes\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Quotes\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/quotes/key={key} [operationId: get.by.projectKey.quotes.key={key}] */
    /**
     * Get Quote by Key
     *
     * Retrieves a Quote with the provided `key`.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Quotes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Quotes\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Quotes\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/quotes/key={key} [operationId: head.by.projectKey.quotes.key={key}] */
    /**
     * Check if Quote exists by Key
     *
     * Checks if a Quote exists with the provided `key`. Returns a `200 OK` status if the Quote exists, or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Quotes\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Quotes\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/quotes/key={key} [operationId: post.by.projectKey.quotes.key={key}] */
    /**
     * Update Quote by Key
     *
     * Updates a Quote in the Project using one or more [update actions](/api/projects/quotes#update-actions).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Quotes\KeyKey $identifier, \CommercetoolsSDK\DTOs\Quote\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Quotes\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Quotes\KeyKey::class)->post($identifier, $body, $query);
    }
}
