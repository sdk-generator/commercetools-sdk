<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\AssociateRoles;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/associate-roles/key={key} [operationId: delete.by.projectKey.associate-roles.key={key}] */
    /**
     * Delete AssociateRole by Key
     *
     * Deleting an AssociateRole generates the [AssociateRoleDeleted](ctp:api:type:AssociateRoleDeletedMessage) Message. An AssociateRole can only be deleted if it is not assigned to any [Associates](ctp:api:type:Associate).
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\AssociateRoles\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AssociateRoles\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\AssociateRole
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AssociateRoles\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/associate-roles/key={key} [operationId: get.by.projectKey.associate-roles.key={key}] */
    /**
     * Get AssociateRole by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\AssociateRoles\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AssociateRoles\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\AssociateRole
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AssociateRoles\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/associate-roles/key={key} [operationId: head.by.projectKey.associate-roles.key={key}] */
    /**
     * Check if AssociateRole exists by Key
     *
     * Checks if an AssociateRole exists with the provided `key`. Returns a `200` status if the AssociateRole exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\AssociateRoles\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AssociateRoles\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/associate-roles/key={key} [operationId: post.by.projectKey.associate-roles.key={key}] */
    /**
     * Update AssociateRole by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\AssociateRoles\KeyKey $identifier, \CommercetoolsSDK\DTOs\AssociateRole\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AssociateRoles\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\AssociateRole
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AssociateRoles\KeyKey::class)->post($identifier, $body, $query);
    }
}
