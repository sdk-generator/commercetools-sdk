<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\AsAssociate\ByAssociateId;

final class BusinessUnits extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/as-associate/{associateId}/business-units [operationId: get.by.projectKey.as-associate.by.associateId.business-units] */
    /**
     * Query BusinessUnits as Associate
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\Get $query = null): \CommercetoolsSDK\DTOs\BusinessUnit\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/as-associate/{associateId}/business-units [operationId: head.by.projectKey.as-associate.by.associateId.business-units] */
    /**
     * Check if BusinessUnit exists by Query Predicate as Associate
     *
     * Checks if one or more BusinessUnits exist for the provided query predicate. Returns a `200` status if any BusinessUnits match the query predicate, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::class)->head($identifier, $query);
    }

    /** POST /{projectKey}/as-associate/{associateId}/business-units [operationId: post.by.projectKey.as-associate.by.associateId.business-units] */
    /**
     * Create BusinessUnit as Associate
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits $identifier, \CommercetoolsSDK\DTOs\BusinessUnit\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\Post $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::class)->post($identifier, $body, $query);
    }

    /** GET /{projectKey}/as-associate/{associateId}/business-units/{ID} [operationId: get.by.projectKey.as-associate.by.associateId.business-units.by.ID] */
    /**
     * Get BusinessUnit by ID as Associate
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\ByID\Get $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/as-associate/{associateId}/business-units/{ID} [operationId: head.by.projectKey.as-associate.by.associateId.business-units.by.ID] */
    /**
     * Check if BusinessUnit exists by ID as Associate
     *
     * Checks if a BusinessUnit exists with the provided `id`. Returns a `200` status if the BusinessUnit exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::class)->headByID($identifier);
    }

    /** POST /{projectKey}/as-associate/{associateId}/business-units/{ID} [operationId: post.by.projectKey.as-associate.by.associateId.business-units.by.ID] */
    /**
     * Update BusinessUnit by ID as Associate
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\ByID $identifier, \CommercetoolsSDK\DTOs\BusinessUnit\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits\ByID\Post $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits::class)->postByID($identifier, $body, $query);
    }
}
