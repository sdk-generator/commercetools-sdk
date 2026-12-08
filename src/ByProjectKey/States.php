<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class States extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/states [operationId: get.by.projectKey.states] */
    /**
     * Query States
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\States\Get $query = null): \CommercetoolsSDK\DTOs\State\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/states [operationId: head.by.projectKey.states] */
    /**
     * Check if State exists by Query Predicate
     *
     * Checks if one or more States exist for the provided query predicate. Returns a `200` status if any States match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\States\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/states [operationId: post.by.projectKey.states] */
    /**
     * Create State
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\State\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\States\Post $query = null): \CommercetoolsSDK\DTOs\State
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/states/{ID} [operationId: delete.by.projectKey.states.by.ID] */
    /**
     * Delete State by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\States\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\States\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\State
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/states/{ID} [operationId: get.by.projectKey.states.by.ID] */
    /**
     * Get State by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\States\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\States\ByID\Get $query = null): \CommercetoolsSDK\DTOs\State
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/states/{ID} [operationId: head.by.projectKey.states.by.ID] */
    /**
     * Check if State exists by ID
     *
     * Checks if a State exists with the provided `id`. Returns a `200` status if the State exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\States\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States::class)->headByID($identifier);
    }

    /** POST /{projectKey}/states/{ID} [operationId: post.by.projectKey.states.by.ID] */
    /**
     * Update State by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\States\ByID $identifier, \CommercetoolsSDK\DTOs\State\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\States\ByID\Post $query = null): \CommercetoolsSDK\DTOs\State
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\States::class)->postByID($identifier, $body, $query);
    }
}
