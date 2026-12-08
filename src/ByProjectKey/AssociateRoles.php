<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class AssociateRoles extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/associate-roles [operationId: get.by.projectKey.associate-roles] */
    /**
     * Query AssociateRoles
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AssociateRoles\Get $query = null): \CommercetoolsSDK\DTOs\AssociateRole\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AssociateRoles::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/associate-roles [operationId: head.by.projectKey.associate-roles] */
    /**
     * Check if AssociateRole exists by Query Predicate
     *
     * Checks if one or more AssociateRoles exist for the provided query predicate. Returns a `200` status if any AssociateRole match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AssociateRoles\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AssociateRoles::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/associate-roles [operationId: post.by.projectKey.associate-roles] */
    /**
     * Create AssociateRole
     *
     * Creating a Associate Role generates the [AssociateRoleCreated](ctp:api:type:AssociateRoleCreatedMessage) Message.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\AssociateRole\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AssociateRoles\Post $query = null): \CommercetoolsSDK\DTOs\AssociateRole
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AssociateRoles::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/associate-roles/{ID} [operationId: delete.by.projectKey.associate-roles.by.ID] */
    /**
     * Delete AssociateRole by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\AssociateRoles\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AssociateRoles\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\AssociateRole
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AssociateRoles::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/associate-roles/{ID} [operationId: get.by.projectKey.associate-roles.by.ID] */
    /**
     * Get AssociateRole by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\AssociateRoles\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AssociateRoles\ByID\Get $query = null): \CommercetoolsSDK\DTOs\AssociateRole
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AssociateRoles::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/associate-roles/{ID} [operationId: head.by.projectKey.associate-roles.by.ID] */
    /**
     * Check if AssociateRole exists by ID
     *
     * Checks if an AssociateRole exists with the provided `id`. Returns a `200` status if the AssociateRole exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\AssociateRoles\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AssociateRoles::class)->headByID($identifier);
    }

    /** POST /{projectKey}/associate-roles/{ID} [operationId: post.by.projectKey.associate-roles.by.ID] */
    /**
     * Update AssociateRole by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\AssociateRoles\ByID $identifier, \CommercetoolsSDK\DTOs\AssociateRole\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AssociateRoles\ByID\Post $query = null): \CommercetoolsSDK\DTOs\AssociateRole
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AssociateRoles::class)->postByID($identifier, $body, $query);
    }
}
