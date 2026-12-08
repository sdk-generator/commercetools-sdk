<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\VariantProjections;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/variant-projections/key={key} [operationId: get.by.projectKey.variant-projections.key={key}] */
    /**
     * Get VariantProjection by Key
     *
     * Retrieves a Variant Projection by its key.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\VariantProjections\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\VariantProjections\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Variant\Projection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\VariantProjections\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/variant-projections/key={key} [operationId: head.by.projectKey.variant-projections.key={key}] */
    /**
     * Check if VariantProjection exists by Key
     *
     * Checks if a VariantProjection exists with the provided `key`. Returns a `200` status if the VariantProjection exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\VariantProjections\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\VariantProjections\KeyKey\Head $query = null): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\VariantProjections\KeyKey::class)->head($identifier, $query);
    }
}
