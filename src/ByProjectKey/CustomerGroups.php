<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class CustomerGroups extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/customer-groups [operationId: get.by.projectKey.customer-groups] */
    /**
     * Query CustomerGroups
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomerGroups\Get $query = null): \CommercetoolsSDK\DTOs\Customer\GroupPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomerGroups::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/customer-groups [operationId: head.by.projectKey.customer-groups] */
    /**
     * Check if CustomerGroup exists by Query Predicate
     *
     * Checks if one or more CustomerGroups exist for the provided query predicate. Returns a `200` status if any CustomerGroup match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomerGroups\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomerGroups::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/customer-groups [operationId: post.by.projectKey.customer-groups] */
    /**
     * Create CustomerGroup
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Customer\GroupDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomerGroups\Post $query = null): \CommercetoolsSDK\DTOs\Customer\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomerGroups::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/customer-groups/{ID} [operationId: delete.by.projectKey.customer-groups.by.ID] */
    /**
     * Delete CustomerGroup by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\CustomerGroups\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomerGroups\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Customer\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomerGroups::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/customer-groups/{ID} [operationId: get.by.projectKey.customer-groups.by.ID] */
    /**
     * Get CustomerGroup by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\CustomerGroups\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomerGroups\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Customer\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomerGroups::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/customer-groups/{ID} [operationId: head.by.projectKey.customer-groups.by.ID] */
    /**
     * Check if CustomerGroup exists by ID
     *
     * Checks if a CustomerGroup exists with the provided `id`. Returns a `200` status if the CustomerGroup exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\CustomerGroups\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomerGroups::class)->headByID($identifier);
    }

    /** POST /{projectKey}/customer-groups/{ID} [operationId: post.by.projectKey.customer-groups.by.ID] */
    /**
     * Update CustomerGroup by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\CustomerGroups\ByID $identifier, \CommercetoolsSDK\DTOs\Customer\GroupUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomerGroups\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Customer\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\CustomerGroups::class)->postByID($identifier, $body, $query);
    }
}
