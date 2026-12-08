<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\StagedQuotes;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/staged-quotes/key={key} [operationId: delete.by.projectKey.staged-quotes.key={key}] */
    /**
     * Delete StagedQuote by Key
     *
     * Deletes a StagedQuote in the Project.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\StagedQuotes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StagedQuotes\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StagedQuotes\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/staged-quotes/key={key} [operationId: get.by.projectKey.staged-quotes.key={key}] */
    /**
     * Get StagedQuote by Key
     *
     * Retrieves a StagedQuote with the provided `key`.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\StagedQuotes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StagedQuotes\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StagedQuotes\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/staged-quotes/key={key} [operationId: head.by.projectKey.staged-quotes.key={key}] */
    /**
     * Check if StagedQuote exists by Key
     *
     * Checks if a StagedQuote exists with the provided `key`. Returns a `200 OK` status if the StagedQuote exists, or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\StagedQuotes\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StagedQuotes\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/staged-quotes/key={key} [operationId: post.by.projectKey.staged-quotes.key={key}] */
    /**
     * Update StagedQuote by Key
     *
     * Updates a StagedQuote in the Project using one or more [update actions](/api/projects/staged-quotes#update-actions).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\StagedQuotes\KeyKey $identifier, \CommercetoolsSDK\DTOs\StagedQuoteUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StagedQuotes\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StagedQuotes\KeyKey::class)->post($identifier, $body, $query);
    }
}
