<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class StandalonePrices extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/standalone-prices [operationId: get.by.projectKey.standalone-prices] */
    /**
     * Query StandalonePrices
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StandalonePrices\Get $query = null): \CommercetoolsSDK\DTOs\StandalonePrice\PagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StandalonePrices::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/standalone-prices [operationId: head.by.projectKey.standalone-prices] */
    /**
     * Check if StandalonePrice exists by Query Predicate
     *
     * Checks if one or more StandalonePrices exist for the provided query predicate. Returns a `200` status if any StandalonePrices match the query predicate, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StandalonePrices\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StandalonePrices::class)->head($projectKey, $query);
    }

    /** POST /{projectKey}/standalone-prices [operationId: post.by.projectKey.standalone-prices] */
    /**
     * Create StandalonePrice
     *
     * Creating a Standalone Price produces the [StandalonePriceCreated](ctp:api:type:StandalonePriceCreatedMessage) Message.
     *
     * - If the Standalone Price has the same price scope as an existing Standalone Price, a [DuplicateStandalonePriceScope](ctp:api:type:DuplicateStandalonePriceScopeError) error is returned.
     * - If the Standalone Price has overlapping validity periods within the same price scope, a [OverlappingStandalonePriceValidity](ctp:api:type:OverlappingStandalonePriceValidityError) error is returned. A Price without validity period does not conflict with a Price defined for a time period.
     * - If a modification is already in progress for the exact combination of SKU and price scope fields, an [ExactLockConflict](ctp:api:type:ExactLockConflictError) error is returned.
     * - If a modification is already in progress for the combination of SKU and price scope fields (but potentially different validity period), a [ValidityLockConflict](ctp:api:type:ValidityLockConflictError) error is returned.
     */
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\StandalonePrice\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StandalonePrices\Post $query = null): \CommercetoolsSDK\DTOs\StandalonePrice
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StandalonePrices::class)->post($projectKey, $body, $query);
    }

    /** DELETE /{projectKey}/standalone-prices/{ID} [operationId: delete.by.projectKey.standalone-prices.by.ID] */
    /**
     * Delete StandalonePrice by ID
     *
     * Produces the [StandalonePriceDeleted](ctp:api:type:StandalonePriceDeletedMessage) Message.
     */
    public static function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\StandalonePrices\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StandalonePrices\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\StandalonePrice
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StandalonePrices::class)->deleteByID($identifier, $query);
    }

    /** GET /{projectKey}/standalone-prices/{ID} [operationId: get.by.projectKey.standalone-prices.by.ID] */
    /**
     * Get StandalonePrice by ID
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\StandalonePrices\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StandalonePrices\ByID\Get $query = null): \CommercetoolsSDK\DTOs\StandalonePrice
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StandalonePrices::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/standalone-prices/{ID} [operationId: head.by.projectKey.standalone-prices.by.ID] */
    /**
     * Check if StandalonePrice exists by ID
     *
     * Checks if a StandalonePrice exists with the provided `id`. Returns a `200` status if the StandalonePrice exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\StandalonePrices\ByID $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StandalonePrices::class)->headByID($identifier);
    }

    /** POST /{projectKey}/standalone-prices/{ID} [operationId: post.by.projectKey.standalone-prices.by.ID] */
    /**
     * Update StandalonePrice by ID
     *
     * If a modification is already in progress for the exact combination of SKU and price scope fields, an [ExactLockConflict](ctp:api:type:ExactLockConflictError) error is returned.
     *
     * If a modification is already in progress for the combination of SKU and price scope fields (but potentially different validity period), a [ValidityLockConflict](ctp:api:type:ValidityLockConflictError) error is returned.
     */
    public static function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\StandalonePrices\ByID $identifier, \CommercetoolsSDK\DTOs\StandalonePrice\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StandalonePrices\ByID\Post $query = null): \CommercetoolsSDK\DTOs\StandalonePrice
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StandalonePrices::class)->postByID($identifier, $body, $query);
    }
}
