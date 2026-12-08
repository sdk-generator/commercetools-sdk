<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Products;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/products/key={key} [operationId: delete.by.projectKey.products.key={key}] */
    /**
     * Delete Product by Key
     *
     * If [Product price selection query parameters](/api/projects/productProjections#product-price-selection) are provided, the selected Prices are added to the response.
     * Produces the [ProductDeleted](/projects/messages/product-catalog-messages#product-deleted) Message.
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Products\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Products\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Product
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Products\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/products/key={key} [operationId: get.by.projectKey.products.key={key}] */
    /**
     * Get Product by Key
     *
     * If [Product price selection query parameters](/api/projects/productProjections#product-price-selection) are provided, the selected Prices are added to the response.
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Products\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Products\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Product
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Products\KeyKey::class)->get($identifier, $query);
    }

    /** HEAD /{projectKey}/products/key={key} [operationId: head.by.projectKey.products.key={key}] */
    /**
     * Check if Product exists by Key
     *
     * Checks if a Product exists with the provided `key`. Returns a `200` status if the Product exists, or a `404` status otherwise.
     */
    public static function head(\CommercetoolsSDK\PathParams\ByProjectKey\Products\KeyKey $identifier): void
    {
        self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Products\KeyKey::class)->head($identifier);
    }

    /** POST /{projectKey}/products/key={key} [operationId: post.by.projectKey.products.key={key}] */
    /**
     * Update Product by Key
     *
     * A failed response can return a [DuplicatePriceScope](ctp:api:type:DuplicatePriceScopeError), [OverlappingPriceValidity](ctp:api:type:OverlappingPriceValidityError), [DuplicateVariantValues](ctp:api:type:DuplicateVariantValuesError), [DuplicateAttributeValue](ctp:api:type:DuplicateAttributeValueError), or [DuplicateAttributeValues](ctp:api:type:DuplicateAttributeValuesError) error.
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\Products\KeyKey $identifier, \CommercetoolsSDK\DTOs\Product\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Products\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Product
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Products\KeyKey::class)->post($identifier, $body, $query);
    }
}
