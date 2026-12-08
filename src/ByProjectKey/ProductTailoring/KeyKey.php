<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\ProductTailoring;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/product-tailoring/key={key} [operationId: delete.by.projectKey.product-tailoring.key={key}] */
    /**
     * Delete ProductTailoring by Key
     *
     * Generates the [ProductTailoringDeleted](ctp:api:type:ProductTailoringDeletedMessage) Message.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTailoring\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTailoring\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Product\Tailoring
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTailoring\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/product-tailoring/key={key} [operationId: get.by.projectKey.product-tailoring.key={key}] */
    /**
     * Get ProductTailoring by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTailoring\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTailoring\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Product\Tailoring
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTailoring\KeyKey::class)->get($identifier, $query);
    }

    /** POST /{projectKey}/product-tailoring/key={key} [operationId: post.by.projectKey.product-tailoring.key={key}] */
    /**
     * Update ProductTailoring by Key
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\ProductTailoring\KeyKey $identifier, \CommercetoolsSDK\DTOs\Product\TailoringUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductTailoring\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Product\Tailoring
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\ProductTailoring\KeyKey::class)->post($identifier, $body, $query);
    }
}
