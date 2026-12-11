<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ShippingInfo extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'price',
        'shippingMethodName',
        'shippingMethodState',
        'shippingRate',
    ];

    /**
     * Information on how items are delivered to customers.
     */
    public \CommercetoolsSDK\Collections\DeliveryArray $deliveries;
    public \CommercetoolsSDK\DTOs\Discounted\LineItemPrice $discountedPrice;
    public \CommercetoolsSDK\DTOs\EstimatedDelivery $estimatedDelivery;
    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $price;
    public \CommercetoolsSDK\DTOs\ShippingMethod\Reference $shippingMethod;
    /**
     * Name of the Shipping Method.
     */
    public string $shippingMethodName;
    public \CommercetoolsSDK\Enums\State\ShippingMethodEnum $shippingMethodState;
    public \CommercetoolsSDK\DTOs\ShippingRate $shippingRate;
    public \CommercetoolsSDK\DTOs\TaxCategory\Reference $taxCategory;
    public \CommercetoolsSDK\DTOs\TaxRate $taxRate;
    public \CommercetoolsSDK\DTOs\Taxed\ItemPrice $taxedPrice;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'deliveries' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->deliveries = new \CommercetoolsSDK\Collections\DeliveryArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Delivery::class)) : parent::assignMember($name, $value),
            'discountedPrice' => $value instanceof \stdClass ? $this->discountedPrice = new \CommercetoolsSDK\DTOs\Discounted\LineItemPrice($value) : parent::assignMember($name, $value),
            'estimatedDelivery' => $value instanceof \stdClass ? $this->estimatedDelivery = new \CommercetoolsSDK\DTOs\EstimatedDelivery($value) : parent::assignMember($name, $value),
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            'shippingMethodName' => is_string($value) ? $this->shippingMethodName = $value : parent::assignMember($name, $value),
            'shippingMethodState' => is_string($value) ? $this->shippingMethodState = \CommercetoolsSDK\Enums\State\ShippingMethodEnum::from($value) : parent::assignMember($name, $value),
            'shippingRate' => $value instanceof \stdClass ? $this->shippingRate = new \CommercetoolsSDK\DTOs\ShippingRate($value) : parent::assignMember($name, $value),
            'taxRate' => $value instanceof \stdClass ? $this->taxRate = new \CommercetoolsSDK\DTOs\TaxRate($value) : parent::assignMember($name, $value),
            'taxedPrice' => $value instanceof \stdClass ? $this->taxedPrice = new \CommercetoolsSDK\DTOs\Taxed\ItemPrice($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
