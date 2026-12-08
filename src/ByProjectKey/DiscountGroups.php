<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class DiscountGroups extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/discount-groups [operationId: get.by.projectKey.discount-groups] */
    /**
     * Query DiscountGroups
     *
     * Retrieves all DiscountGroups in the Project.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountGroups\Get $query = null): \CommercetoolsSDK\DTOs\Discount\GroupPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountGroups::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/discount-groups [operationId: head.by.projectKey.discount-groups] */
    /**
     * Check if DiscountGroup exists by Query Predicate
     *
     * Checks if one or more DiscountGroups exist for the provided query predicate.
     * Returns a `200` status if any DiscountGroups match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountGroups\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountGroups::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/discount-groups [operationId: post.by.projectKey.discount-groups] */
    /**
     * Create DiscountGroup
     *
     * Creates a DiscountGroup in the Project.
     * This request generates the [DiscountGroupCreated](ctp:api:type:DiscountGroupCreatedMessage) Message.
     *
     * If the [limit](/api/limits#discount-groups) for active Discount Groups has been reached, a [MaxDiscountGroupsReached](ctp:api:type:MaxDiscountGroupsReachedError) error is returned.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Discount\GroupDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountGroups\Post $query = null): \CommercetoolsSDK\DTOs\Discount\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountGroups::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/discount-groups/{ID} [operationId: delete.by.projectKey.discount-groups.by.ID] */
    /**
     * Delete DiscountGroup by ID
     *
     * Deletes a DiscountGroup in the Project.
     * This request generates the [DiscountGroupDeleted](ctp:api:type:DiscountGroupDeletedMessage) Message.
     *
     * If the DiscountGroup is referenced by a CartDiscount, a [ReferenceExists](ctp:api:type:ReferenceExistsError) error is returned.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountGroups\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Discount\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountGroups::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/discount-groups/{ID} [operationId: get.by.projectKey.discount-groups.by.ID] */
    /**
     * Get DiscountGroup by ID
     *
     * Retrieves a DiscountGroup with the provided `id`.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountGroups\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Discount\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountGroups::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/discount-groups/{ID} [operationId: head.by.projectKey.discount-groups.by.ID] */
    /**
     * Check if DiscountGroup exists by ID
     *
     * Checks if a DiscountGroup exists with the provided `id`.
     * Returns a `200` status if a DiscountGroup exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountGroups::class)->headByID($identifier);
    }

    /** POST /{projectKey}/discount-groups/{ID} [operationId: post.by.projectKey.discount-groups.by.ID] */
    /**
     * Update DiscountGroup by ID
     *
     * Updates a DiscountGroup in the Project using one or more [update actions](/api/projects/discount-groups#update-actions).
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\ByID $identifier, \CommercetoolsSDK\DTOs\Discount\GroupUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountGroups\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Discount\Group
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\DiscountGroups::class)->postByID($identifier, $body, $query);
    }
}
