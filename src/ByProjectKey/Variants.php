<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Variants extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/variants [operationId: get.by.projectKey.variants] */
    /**
     * Query Variants
     *
     * Queries Variants matching the provided predicates.
     * This endpoint returns both current (published) and staged (draft) data for each Variant.
     *
     * When querying an Attribute, you must always include both the `attribute-name` and `attribute-value` details in the QueryPredicate. Otherwise, a [400 Bad Request](/errors#400-bad-request) error will occur.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Variants\Get $query = null): \CommercetoolsSDK\DTOs\Variant\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Variants::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/variants [operationId: head.by.projectKey.variants] */
    /**
     * Check if Variant exists by Query Predicate
     *
     * Checks if a Variant exists for the provided query predicate.
     * Returns a `200` status if any Variants match, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Variants\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Variants::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/variants [operationId: post.by.projectKey.variants] */
    /**
     * Create Variant
     *
     * Creates a new Variant with only the current representation. Produces the [VariantCreated](ctp:api:type:VariantCreatedMessage) Message.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Variant\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Variants\Post $query = null): \CommercetoolsSDK\DTOs\Variant
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Variants::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/variants/{ID} [operationId: delete.by.projectKey.variants.by.ID] */
    /**
     * Delete Variant by ID
     *
     * Deletes a Variant identified by its ID.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Variants\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Variants\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Variant
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Variants::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/variants/{ID} [operationId: get.by.projectKey.variants.by.ID] */
    /**
     * Get Variant by ID
     *
     * Retrieves a Variant by its ID.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Variants\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Variants\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Variant
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Variants::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/variants/{ID} [operationId: head.by.projectKey.variants.by.ID] */
    /**
     * Check if Variant exists by ID
     *
     * Checks if a Variant exists by its ID.
     * Returns a `200` status if the Variant exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Variants\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Variants::class)->headByID($identifier);
    }

    /** POST /{projectKey}/variants/{ID} [operationId: post.by.projectKey.variants.by.ID] */
    /**
     * Update Variant by ID
     *
     * Updates a Variant identified by its ID.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Variants\ByID $identifier, \CommercetoolsSDK\DTOs\Variant\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Variants\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Variant
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Variants::class)->postByID($identifier, $body, $query);
    }
}
