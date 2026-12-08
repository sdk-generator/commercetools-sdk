<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey;

final class VariantProjections extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/variant-projections [operationId: get.by.projectKey.variant-projections] */
    /**
     * Query VariantProjections
     *
     * Queries Variant Projections matching the provided predicates.
     *
     * By default, this endpoint returns the `current` representation where variants are published.
     *
     * Required access scopes:
     *
     * - To retrieve the current representation of published Variants, the `view_published_products:{projectKey}` scope is required.
     *
     * - To retrieve the staged representation (draft data), the API Client must have the `view_products:{projectKey}` scope.
     */
    public static function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\VariantProjections\Get $query = null): \CommercetoolsSDK\DTOs\Variant\ProjectionPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\VariantProjections::class)->get($projectKey, $query);
    }

    /** HEAD /{projectKey}/variant-projections [operationId: head.by.projectKey.variant-projections] */
    /**
     * Check if VariantProjection exists by Query Predicate
     *
     * Checks if a Variant Projection exists for the provided query predicate.
     * Returns a `200` status if any Variant Projections match, or a `404` status otherwise.
     */
    public static function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\VariantProjections\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\VariantProjections::class)->head($projectKey, $query);
    }

    /** GET /{projectKey}/variant-projections/{ID} [operationId: get.by.projectKey.variant-projections.by.ID] */
    /**
     * Get VariantProjection by ID
     *
     * Retrieves a Variant Projection by its ID.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\VariantProjections\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\VariantProjections\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Variant\Projection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\VariantProjections::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/variant-projections/{ID} [operationId: head.by.projectKey.variant-projections.by.ID] */
    /**
     * Check if VariantProjection exists by ID
     *
     * Checks if a VariantProjection exists with the provided `id`. Returns a `200` status if the VariantProjection exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\VariantProjections\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\VariantProjections\ByID\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\VariantProjections::class)->headByID($identifier, $query);
    }
}
