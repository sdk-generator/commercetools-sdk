<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\VariantProjections;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/in-store/key={storeKey}/variant-projections/key={key} [operationId: get.by.projectKey.in-store.key={storeKey}.variant-projections.key={key}] */
    /**
     * Get VariantProjection in Store by Key
     *
     * Retrieves a Variant Projection by its key in the specified [Store](ctp:api:type:Store).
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
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\VariantProjections\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\VariantProjections\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Variant\Projection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\VariantProjections\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/in-store/key={storeKey}/variant-projections/key={key} [operationId: head.by.projectKey.in-store.key={storeKey}.variant-projections.key={key}] */
    /**
     * Check if VariantProjection exists in Store by Key
     *
     * Checks if a Variant Projection exists with the provided `key` in the specified [Store](ctp:api:type:Store).
     * Returns a `200` status if the Variant Projection exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\VariantProjections\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\VariantProjections\KeyKey\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\VariantProjections\KeyKey::class)->head($identifier, $query);
    }
}
