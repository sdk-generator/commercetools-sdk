<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Me;

final class BusinessUnits extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/me/business-units [operationId: get.by.projectKey.me.business-units] */
    /**
     * Query My Business Units
     *
     * Retrieves Business Units for the authenticated Customer. Returns a `200` status if successful, or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\BusinessUnits\Get $query = null): \CommercetoolsSDK\DTOs\BusinessUnit\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\BusinessUnits::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/me/business-units [operationId: head.by.projectKey.me.business-units] */
    /**
     * Check if My Business Unit exists by Query Predicate
     *
     * Checks if one or more BusinessUnits exist for the provided query predicate. Returns a `200` status if any BusinessUnits match the Query Predicate and the Customer has access to them, or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\BusinessUnits\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\BusinessUnits::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/me/business-units [operationId: post.by.projectKey.me.business-units] */
    /**
     * Create My Business Units
     *
     * Automatically assigns the Associate to the Business Unit in the default [Associate Role](ctp:api:type:AssociateRole) defined in [BusinessUnitConfiguration](ctp:api:type:BusinessUnitConfiguration). If there is no default Associate Role configured, this request fails with an [InvalidOperation](ctp:api:type:InvalidOperationError) error. When creating a Division, the Associate must have the `AddChildUnits` [Permission](ctp:api:type:Permission) in the parent unit. If the required [Permission](ctp:api:type:Permission) is missing, an [AssociateMissingPermission](ctp:api:type:AssociateMissingPermissionError) error is returned.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\My\BusinessUnitDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\BusinessUnits\Post $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\BusinessUnits::class)->post($projectKey, $body, $query);
    }

    /** GET /{projectKey}/me/business-units/{ID} [operationId: get.by.projectKey.me.business-units.by.ID] */
    /**
     * Get My Business Unit by ID
     *
     * Returns a Business Unit for a given `id`. Returns a `200` status if the Business Unit exists and the Customer has access to it, or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\BusinessUnits\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\BusinessUnits\ByID\Get $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\BusinessUnits::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/me/business-units/{ID} [operationId: head.by.projectKey.me.business-units.by.ID] */
    /**
     * Check if My Business Unit exists by ID
     *
     * Checks if a BusinessUnit exists with the provided `id`. Returns a `200` status if the BusinessUnit exists and the Customer has access to it, or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\BusinessUnits\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\BusinessUnits::class)->headByID($identifier);
    }

    /** POST /{projectKey}/me/business-units/{ID} [operationId: post.by.projectKey.me.business-units.by.ID] */
    /**
     * Update My Business Units by ID
     *
     * Updates a Business Unit for a given `id`. Returns a `200` status if the Business Unit exists and the Customer has access to it, or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\BusinessUnits\ByID $identifier, \CommercetoolsSDK\DTOs\My\BusinessUnitUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\BusinessUnits\ByID\Post $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Me\BusinessUnits::class)->postByID($identifier, $body, $query);
    }
}
