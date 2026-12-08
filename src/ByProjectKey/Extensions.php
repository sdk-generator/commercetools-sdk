<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Extensions extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/extensions [operationId: get.by.projectKey.extensions] */
    /**
     * Query Extensions
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Extensions\Get $query = null): \CommercetoolsSDK\DTOs\Extension\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Extensions::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/extensions [operationId: head.by.projectKey.extensions] */
    /**
     * Check if Extension exists by Query Predicate
     *
     * Checks if one or more Extensions exist for the provided query predicate. Returns a `200` status if any Extensions match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Extensions\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Extensions::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/extensions [operationId: post.by.projectKey.extensions] */
    /**
     * Create Extension
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Extension\Draft $body): \CommercetoolsSDK\DTOs\Extension
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Extensions::class)->post($projectKey, $body);
    }

    /** DELETE /{projectKey}/extensions/{ID} [operationId: delete.by.projectKey.extensions.by.ID] */
    /**
     * Delete Extension by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Extensions\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Extensions\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Extension
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Extensions::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/extensions/{ID} [operationId: get.by.projectKey.extensions.by.ID] */
    /**
     * Get Extension by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Extensions\ByID $identifier): \CommercetoolsSDK\DTOs\Extension
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Extensions::class)->getByID($identifier);
    }

    /** HEAD /{projectKey}/extensions/{ID} [operationId: head.by.projectKey.extensions.by.ID] */
    /**
     * Check if Extension exists by ID
     *
     * Checks if an Extension exists with the provided `id`. Returns a `200` status if the Extension exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Extensions\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Extensions::class)->headByID($identifier);
    }

    /** POST /{projectKey}/extensions/{ID} [operationId: post.by.projectKey.extensions.by.ID] */
    /**
     * Update Extension by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Extensions\ByID $identifier, \CommercetoolsSDK\DTOs\Extension\Update $body): \CommercetoolsSDK\DTOs\Extension
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Extensions::class)->postByID($identifier, $body);
    }
}
