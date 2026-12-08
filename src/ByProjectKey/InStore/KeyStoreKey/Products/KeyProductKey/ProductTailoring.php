<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey;

final class ProductTailoring extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/in-store/key={storeKey}/products/key={productKey}/product-tailoring [operationId: delete.by.projectKey.in-store.key={storeKey}.products.key={productKey}.product-tailoring] */
    /**
     * Delete ProductTailoring assigned to Product in Store by Product Key
     *
     * Generates the [ProductTailoringDeleted](ctp:api:type:ProductTailoringDeletedMessage) Message.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring\Delete $query = null): \CommercetoolsSDK\DTOs\Product\Tailoring
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/in-store/key={storeKey}/products/key={productKey}/product-tailoring [operationId: get.by.projectKey.in-store.key={storeKey}.products.key={productKey}.product-tailoring] */
    /**
     * Get ProductTailoring assigned to Product in Store by Product Key
     *
     * Gets the current or staged representation of a [Product Tailoring](ctp:api:type:ProductTailoring) by its Product key in the specified [Store](ctp:api:type:Store).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring\Get $query = null): \CommercetoolsSDK\DTOs\Product\Tailoring
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring::class)->get($identifier, $query);
    }

    /** POST /{projectKey}/in-store/key={storeKey}/products/key={productKey}/product-tailoring [operationId: post.by.projectKey.in-store.key={storeKey}.products.key={productKey}.product-tailoring] */
    /**
     * Update ProductTailoring assigned to Product in Store by Product Key
     *
     * Updates the current or staged representation of a [Product Tailoring](ctp:api:type:ProductTailoring) by its Product key in the specified [Store](ctp:api:type:Store).
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring $identifier, \CommercetoolsSDK\DTOs\Product\TailoringUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring\Post $query = null): \CommercetoolsSDK\DTOs\Product\Tailoring
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey\ProductTailoring::class)->post($identifier, $body, $query);
    }
}
