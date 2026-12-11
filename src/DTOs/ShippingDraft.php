<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Wraps all shipping-related information (such as address, rate, deliveries) per Shipping Method for Carts with multiple Shipping Methods.
 */
final class ShippingDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
        'shippingAddress',
    ];

    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * Deliveries to be shipped with the Shipping Method.
     */
    public \CommercetoolsSDK\Collections\Delivery\DraftArray $deliveries;
    public \CommercetoolsSDK\DTOs\External\TaxRateDraft $externalTaxRate;
    /**
     * User-defined unique identifier for the Shipping in a Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\Base\Address $shippingAddress;
    public \CommercetoolsSDK\DTOs\ShippingMethod\Reference $shippingMethod;
    public \CommercetoolsSDK\DTOs\ShippingRateInputDraft $shippingRateInput;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'deliveries' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->deliveries = new \CommercetoolsSDK\Collections\Delivery\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Delivery\Draft::class)) : parent::assignMember($name, $value),
            'externalTaxRate' => $value instanceof \stdClass ? $this->externalTaxRate = new \CommercetoolsSDK\DTOs\External\TaxRateDraft($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'shippingAddress' => $value instanceof \stdClass ? $this->shippingAddress = new \CommercetoolsSDK\DTOs\Base\Address($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
