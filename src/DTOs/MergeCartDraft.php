<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Used for merging an anonymous Cart with a Customer Cart with the [Merge Cart](ctp:api:endpoint:/{projectKey}/carts/customer-id={customerId}/merge:POST) and [Merge Cart in Store](ctp:api:endpoint:/{projectKey}/in-store/key={storeKey}/carts/customer-id={customerId}/merge:POST) endpoints. Either `anonymousCart` or `anonymousId` is required.
 */
final class MergeCartDraft extends \SDKGenerator\Runtime\DTO
{
    public \CommercetoolsSDK\DTOs\Cart\ResourceIdentifier $anonymousCart;
    /**
     * Assigns the Customer to the [Carts](ctp:api:type:Cart) that have the same `anonymousId`. Required if `anonymousCart` is not provided.
     * If both `anonymousCart` and `anonymousId` are provided, this value must match the `anonymousId` of the anonymous [Cart](ctp:api:type:Cart) otherwise, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     */
    public string $anonymousId;
    /**
     * Determines how to merge the anonymous Cart with the existing Customer Cart.
     */
    public \CommercetoolsSDK\Enums\AnonymousCartSignInModeEnum $mergeMode;
    /**
     * Whether the [LineItem](ctp:api:type:LineItem) Product data (`name`, `variant`, and `productType`) of the returned Cart will be updated. If `false`, only the prices, discounts, and tax rates will be updated.
     */
    public bool $updateProductData;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'anonymousId' => is_string($value) ? $this->anonymousId = $value : parent::assignMember($name, $value),
            'mergeMode' => is_string($value) ? $this->mergeMode = \CommercetoolsSDK\Enums\AnonymousCartSignInModeEnum::from($value) : parent::assignMember($name, $value),
            'updateProductData' => is_bool($value) ? $this->updateProductData = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
