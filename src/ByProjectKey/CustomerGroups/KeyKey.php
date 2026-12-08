<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\CustomerGroups;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/customer-groups/key={key} [operationId: delete.by.projectKey.customer-groups.key={key}] */
    /**
     * Delete CustomerGroup by Key
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\CustomerGroups\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomerGroups\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Customer\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomerGroups\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/customer-groups/key={key} [operationId: get.by.projectKey.customer-groups.key={key}] */
    /**
     * Get CustomerGroup by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\CustomerGroups\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomerGroups\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Customer\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomerGroups\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/customer-groups/key={key} [operationId: head.by.projectKey.customer-groups.key={key}] */
    /**
     * Check if CustomerGroup exists by Key
     *
     * Checks if a CustomerGroup exists with the provided `key`. Returns a `200` status if the CustomerGroup exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\CustomerGroups\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomerGroups\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/customer-groups/key={key} [operationId: post.by.projectKey.customer-groups.key={key}] */
    /**
     * Update CustomerGroup by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\CustomerGroups\KeyKey $identifier, \CommercetoolsSDK\DTOs\Customer\GroupUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomerGroups\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Customer\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomerGroups\KeyKey::class)->post($identifier, $body, $query);
    }
}
