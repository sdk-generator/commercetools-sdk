<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey;

final class VariantProjections extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/variant-projections [operationId: get.by.projectKey.in-store.key={storeKey}.variant-projections] */
    /**
     * Query VariantProjections in Store
     *
     * Queries Variant Projections in the specified [Store](ctp:api:type:Store).
     *
     * Only Variants belonging to Products distributed through the Store's configured channels are returned.
     * By default, this endpoint returns the `current` representation of Variants where the `published` flag is `true`.
     *
     * If a [ProductTailoring](ctp:api:type:ProductTailoring) exists for a Product and the given Store, the returned Variant Projections include the tailored Product name, slug, and description, along with the tailored Variant images, assets, and attributes. The `staged` query parameter selects either the current or staged tailored data. When no Product Tailoring exists for a Product and Store, the Variant Projection is returned without Product Tailoring data.
     *
     * Required access scopes:
     *
     * - To retrieve the current representation of published Variants, the `view_published_products:{projectKey}` scope is required.
     *
     * - To retrieve the staged representation, the API Client must have the `view_products:{projectKey}` scope.
     *
     * - To access Variant Projections in the context of a Store, the `view_products:{projectKey}:{storeKey}` scope is required.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\VariantProjections $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\VariantProjections\Get $query = null): \CommercetoolsSDK\DTOs\Variant\ProjectionPagedQuery\Response
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\VariantProjections::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/variant-projections [operationId: head.by.projectKey.in-store.key={storeKey}.variant-projections] */
    /**
     * Check if VariantProjection exists in Store by Query Predicate
     *
     * Checks if one or more Variant Projections exist for the provided query predicate in the specified [Store](ctp:api:type:Store).
     * Returns a `200` status if any Variant Projections match, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\VariantProjections $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\VariantProjections\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\VariantProjections::class)->head($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/variant-projections/{ID} [operationId: get.by.projectKey.in-store.key={storeKey}.variant-projections.by.ID] */
    /**
     * Get VariantProjection in Store by ID
     *
     * Retrieves a Variant Projection by its ID in the specified [Store](ctp:api:type:Store).
     *
     * Only returns Variants belonging to Products distributed through the Store's configured channels.
     *
     * If a [ProductTailoring](ctp:api:type:ProductTailoring) exists for the Product and the given Store, the returned Variant Projection includes the tailored Product name, slug, and description, along with the tailored Variant images, assets, and attributes. The `staged` query parameter selects either the current or staged tailored data. When no Product Tailoring exists for the Product and Store, the Variant Projection is returned without Product Tailoring data.
     *
     * Required access scopes:
     *
     * - To retrieve the current representation, the `view_published_products:{projectKey}` scope is required.
     *
     * - To retrieve the staged representation, the API Client must have the `view_products:{projectKey}` scope.
     *
     * - To access Variant Projections in the context of a Store, the `view_products:{projectKey}:{storeKey}` scope is required.
     */
    public static function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\VariantProjections\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\VariantProjections\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Variant\Projection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\VariantProjections::class)->getByID($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/variant-projections/{ID} [operationId: head.by.projectKey.in-store.key={storeKey}.variant-projections.by.ID] */
    /**
     * Check if VariantProjection exists in Store by ID
     *
     * Checks if a Variant Projection exists with the provided `id` in the specified [Store](ctp:api:type:Store).
     * Returns a `200` status if the Variant Projection exists, or a `404` status otherwise.
     */
    public static function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\VariantProjections\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\VariantProjections\ByID\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\VariantProjections::class)->headByID($identifier, $query);
    }
}
