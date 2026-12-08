<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class BusinessUnits extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/business-units [operationId: get.by.projectKey.business-units] */
    /**
     * Query BusinessUnits
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\BusinessUnits\Get $query = null): \CommercetoolsSDK\DTOs\BusinessUnit\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/business-units [operationId: head.by.projectKey.business-units] */
    /**
     * Check if BusinessUnit exists by Query Predicate
     *
     * Checks if one or more BusinessUnits exist for the provided query predicate. Returns a `200` status if any BusinessUnits match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\BusinessUnits\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/business-units [operationId: post.by.projectKey.business-units] */
    /**
     * Create BusinessUnit
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\BusinessUnit\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\BusinessUnits\Post $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/business-units/{ID} [operationId: delete.by.projectKey.business-units.by.ID] */
    /**
     * Delete BusinessUnit by ID
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\BusinessUnits\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/business-units/{ID} [operationId: get.by.projectKey.business-units.by.ID] */
    /**
     * Get BusinessUnit by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\BusinessUnits\ByID\Get $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/business-units/{ID} [operationId: head.by.projectKey.business-units.by.ID] */
    /**
     * Check if BusinessUnit exists by ID
     *
     * Checks if a BusinessUnit exists with the provided `id`. Returns a `200` status if the BusinessUnit exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits::class)->headByID($identifier);
    }

    /** POST /{projectKey}/business-units/{ID} [operationId: post.by.projectKey.business-units.by.ID] */
    /**
     * Update BusinessUnit by ID
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\ByID $identifier, \CommercetoolsSDK\DTOs\BusinessUnit\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\BusinessUnits\ByID\Post $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits::class)->postByID($identifier, $body, $query);
    }
}
