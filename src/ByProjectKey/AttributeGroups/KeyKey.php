<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\AttributeGroups;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/attribute-groups/key={key} [operationId: delete.by.projectKey.attribute-groups.key={key}] */
    /**
     * Delete AttributeGroup by Key
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AttributeGroups\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Attribute\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AttributeGroups\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/attribute-groups/key={key} [operationId: get.by.projectKey.attribute-groups.key={key}] */
    /**
     * Get AttributeGroup by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AttributeGroups\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Attribute\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AttributeGroups\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/attribute-groups/key={key} [operationId: head.by.projectKey.attribute-groups.key={key}] */
    /**
     * Check if AttributeGroup exists by Key
     *
     * Checks if an AttributeGroup exists with the provided `key`. Returns `200` status if the AttributeGroup exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AttributeGroups\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/attribute-groups/key={key} [operationId: post.by.projectKey.attribute-groups.key={key}] */
    /**
     * Update AttributeGroup by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\KeyKey $identifier, \CommercetoolsSDK\DTOs\Attribute\GroupUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AttributeGroups\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Attribute\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AttributeGroups\KeyKey::class)->post($identifier, $body, $query);
    }
}
