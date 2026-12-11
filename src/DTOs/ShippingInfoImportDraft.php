<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Becomes the `shippingInfo` of the imported Order.
 */
final class ShippingInfoImportDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'price',
        'shippingMethodName',
        'shippingRate',
    ];

    /**
     * Information on how items are to be delivered to customers.
     */
    public \CommercetoolsSDK\Collections\Delivery\DraftArray $deliveries;
    public \CommercetoolsSDK\DTOs\Discounted\LineItemPriceDraft $discountedPrice;
    public \CommercetoolsSDK\DTOs\Money $price;
    public \CommercetoolsSDK\DTOs\ShippingMethod\ResourceIdentifier $shippingMethod;
    /**
     * Name of the Shipping Method.
     */
    public string $shippingMethodName;
    /**
     * Indicates if the [ShippingMethod](ctp:api:type:ShippingMethod) referenced is allowed for the Order or not.
     */
    public \CommercetoolsSDK\Enums\State\ShippingMethodEnum $shippingMethodState;
    public \CommercetoolsSDK\DTOs\ShippingRateDraft $shippingRate;
    public \CommercetoolsSDK\DTOs\TaxCategory\ResourceIdentifier $taxCategory;
    public \CommercetoolsSDK\DTOs\TaxRate $taxRate;
    public \CommercetoolsSDK\DTOs\Taxed\PriceDraft $taxedPrice;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'deliveries' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->deliveries = new \CommercetoolsSDK\Collections\Delivery\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Delivery\Draft::class)) : parent::assignMember($name, $value),
            'discountedPrice' => $value instanceof \stdClass ? $this->discountedPrice = new \CommercetoolsSDK\DTOs\Discounted\LineItemPriceDraft($value) : parent::assignMember($name, $value),
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'shippingMethodName' => is_string($value) ? $this->shippingMethodName = $value : parent::assignMember($name, $value),
            'shippingMethodState' => is_string($value) ? $this->shippingMethodState = \CommercetoolsSDK\Enums\State\ShippingMethodEnum::from($value) : parent::assignMember($name, $value),
            'shippingRate' => $value instanceof \stdClass ? $this->shippingRate = new \CommercetoolsSDK\DTOs\ShippingRateDraft($value) : parent::assignMember($name, $value),
            'taxCategory' => $value instanceof \stdClass ? $this->taxCategory = new \CommercetoolsSDK\DTOs\TaxCategory\ResourceIdentifier($value) : parent::assignMember($name, $value),
            'taxRate' => $value instanceof \stdClass ? $this->taxRate = new \CommercetoolsSDK\DTOs\TaxRate($value) : parent::assignMember($name, $value),
            'taxedPrice' => $value instanceof \stdClass ? $this->taxedPrice = new \CommercetoolsSDK\DTOs\Taxed\PriceDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
