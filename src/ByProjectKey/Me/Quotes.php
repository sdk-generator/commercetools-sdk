<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me;

final class Quotes extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/me/quotes [operationId: get.by.projectKey.me.quotes] */
    /**
     * Query My Quotes
     *
     * Retrieves all Quotes for the authenticated Customer.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Quotes\Get $query = null): \CommercetoolsSDK\DTOs\Quote\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Quotes::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/me/quotes [operationId: head.by.projectKey.me.quotes] */
    /**
     * Check if My Quote exists by Query Predicate
     *
     * Checks if one or more Quotes exist for the provided query predicate for the authenticated Customer.
     * Returns a `200 OK` status if any Quotes match the query predicate, or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Quotes\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Quotes::class)->head($projectKey, $query);
    }

    /** GET /{projectKey}/me/quotes/{ID} [operationId: get.by.projectKey.me.quotes.by.ID] */
    /**
     * Get My Quote by ID
     *
     * Retrieves a Quote with the provided `id` for the authenticated Customer.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Quotes\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Quotes\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Quotes::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/me/quotes/{ID} [operationId: head.by.projectKey.me.quotes.by.ID] */
    /**
     * Check if My Quote exists by ID
     *
     * Checks if a Quote exists with the provided `id` for the authenticated Customer.
     * Returns a `200 OK` status if the Quote exists or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Quotes\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Quotes::class)->headByID($identifier);
    }

    /** POST /{projectKey}/me/quotes/{ID} [operationId: post.by.projectKey.me.quotes.by.ID] */
    /**
     * Update My Quote by ID
     *
     * Updates a Quote for the authenticated Customer using one or more [update actions](/api/projects/quotes#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Quotes\ByID $identifier, \CommercetoolsSDK\DTOs\My\QuoteUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Quotes\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Quote
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\Quotes::class)->postByID($identifier, $body, $query);
    }
}
