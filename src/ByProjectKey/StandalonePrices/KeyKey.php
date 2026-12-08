<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\StandalonePrices;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/standalone-prices/key={key} [operationId: delete.by.projectKey.standalone-prices.key={key}] */
    /**
     * Delete StandalonePrice by Key
     *
     * Produces the [StandalonePriceDeleted](ctp:api:type:StandalonePriceDeletedMessage) Message.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\StandalonePrices\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StandalonePrices\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\StandalonePrice
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StandalonePrices\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/standalone-prices/key={key} [operationId: get.by.projectKey.standalone-prices.key={key}] */
    /**
     * Get StandalonePrice by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\StandalonePrices\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StandalonePrices\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\StandalonePrice
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StandalonePrices\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/standalone-prices/key={key} [operationId: head.by.projectKey.standalone-prices.key={key}] */
    /**
     * Check if StandalonePrice exists by Key
     *
     * Checks if a StandalonePrice exists with the provided `key`. Returns a `200` status if the StandalonePrice exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\StandalonePrices\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StandalonePrices\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/standalone-prices/key={key} [operationId: post.by.projectKey.standalone-prices.key={key}] */
    /**
     * Update StandalonePrice by Key
     *
     * If a modification is already in progress for the exact combination of SKU and price scope fields, an [ExactLockConflict](ctp:api:type:ExactLockConflictError) error is returned.
     *
     * If a modification is already in progress for the combination of SKU and price scope fields (but potentially different validity period), a [ValidityLockConflict](ctp:api:type:ValidityLockConflictError) error is returned.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\StandalonePrices\KeyKey $identifier, \CommercetoolsSDK\DTOs\StandalonePrice\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\StandalonePrices\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\StandalonePrice
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\StandalonePrices\KeyKey::class)->post($identifier, $body, $query);
    }
}
