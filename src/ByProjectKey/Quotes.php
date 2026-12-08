<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Quotes extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/quotes [operationId: get.by.projectKey.quotes] */
    /**
     * Query Quotes
     *
     * Retrieves all Quotes in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Quotes\Get $query = null): \CommercetoolsSDK\DTOs\Quote\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Quotes::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/quotes [operationId: head.by.projectKey.quotes] */
    /**
     * Check if Quote exists by Query Predicate
     *
     * Checks if one or more Quotes exist for the provided query predicate. Returns a `200 OK` status if any Quotes match the query predicate, or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Quotes\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Quotes::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/quotes [operationId: post.by.projectKey.quotes] */
    /**
     * Create Quote
     *
     * Creates a Quote in the Project.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Quote\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Quotes\Post $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Quotes::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/quotes/{ID} [operationId: delete.by.projectKey.quotes.by.ID] */
    /**
     * Delete Quote by ID
     *
     * Deletes a Quote in the Project.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Quotes\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Quotes\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Quotes::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/quotes/{ID} [operationId: get.by.projectKey.quotes.by.ID] */
    /**
     * Get Quote by ID
     *
     * Retrieves a Quote with the provided `id`.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Quotes\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Quotes\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Quotes::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/quotes/{ID} [operationId: head.by.projectKey.quotes.by.ID] */
    /**
     * Check if Quote exists by ID
     *
     * Checks if a Quote exists with the provided `id`. Returns a `200 OK` status if the Quote exists, or a [Not Found](/api/errors#404-not-found) error otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Quotes\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Quotes::class)->headByID($identifier);
    }

    /** POST /{projectKey}/quotes/{ID} [operationId: post.by.projectKey.quotes.by.ID] */
    /**
     * Update Quote by ID
     *
     * Updates a Quote in the Project using one or more [update actions](/api/projects/quotes#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Quotes\ByID $identifier, \CommercetoolsSDK\DTOs\Quote\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Quotes\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Quotes::class)->postByID($identifier, $body, $query);
    }
}
