<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class Types extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/types [operationId: get.by.projectKey.types] */
    /**
     * Query Types
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Types\Get $query = null): \CommercetoolsSDK\DTOs\Type\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Types::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/types [operationId: head.by.projectKey.types] */
    /**
     * Check if Type exists by Query Predicate
     *
     * Checks if one or more Types exist for the provided query predicate. Returns a `200` status if any Types match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Types\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Types::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/types [operationId: post.by.projectKey.types] */
    /**
     * Create Type
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Type\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Types\Post $query = null): \CommercetoolsSDK\DTOs\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Types::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/types/{ID} [operationId: delete.by.projectKey.types.by.ID] */
    /**
     * Delete Type by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Types\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Types\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Types::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/types/{ID} [operationId: get.by.projectKey.types.by.ID] */
    /**
     * Get Type by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Types\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Types\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Types::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/types/{ID} [operationId: head.by.projectKey.types.by.ID] */
    /**
     * Check if Type exists by ID
     *
     * Checks if a Type exists with the provided `id`. Returns a `200` status if the Type exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Types\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Types::class)->headByID($identifier);
    }

    /** POST /{projectKey}/types/{ID} [operationId: post.by.projectKey.types.by.ID] */
    /**
     * Update Type by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Types\ByID $identifier, \CommercetoolsSDK\DTOs\Type\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Types\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Types::class)->postByID($identifier, $body, $query);
    }
}
