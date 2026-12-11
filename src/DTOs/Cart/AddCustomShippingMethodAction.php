<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class AddCustomShippingMethodAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'shippingAddress',
        'shippingKey',
        'shippingMethodName',
        'shippingRate',
    ];

    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * Deliveries to be shipped with the custom Shipping Method.
     */
    public \CommercetoolsSDK\Collections\Delivery\DraftArray $deliveries;
    public \CommercetoolsSDK\DTOs\External\TaxRateDraft $externalTaxRate;
    public \CommercetoolsSDK\DTOs\Base\Address $shippingAddress;
    /**
     * User-defined identifier for the custom Shipping Method that must be unique across the Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public string $shippingKey;
    /**
     * Name of the custom Shipping Method.
     */
    public string $shippingMethodName;
    public \CommercetoolsSDK\DTOs\ShippingRateDraft $shippingRate;
    public \CommercetoolsSDK\DTOs\ShippingRateInputDraft $shippingRateInput;
    public \CommercetoolsSDK\DTOs\TaxCategory\ResourceIdentifier $taxCategory;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'deliveries' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->deliveries = new \CommercetoolsSDK\Collections\Delivery\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Delivery\Draft::class)) : parent::assignMember($name, $value),
            'externalTaxRate' => $value instanceof \stdClass ? $this->externalTaxRate = new \CommercetoolsSDK\DTOs\External\TaxRateDraft($value) : parent::assignMember($name, $value),
            'shippingAddress' => $value instanceof \stdClass ? $this->shippingAddress = new \CommercetoolsSDK\DTOs\Base\Address($value) : parent::assignMember($name, $value),
            'shippingKey' => is_string($value) ? $this->shippingKey = $value : parent::assignMember($name, $value),
            'shippingMethodName' => is_string($value) ? $this->shippingMethodName = $value : parent::assignMember($name, $value),
            'shippingRate' => $value instanceof \stdClass ? $this->shippingRate = new \CommercetoolsSDK\DTOs\ShippingRateDraft($value) : parent::assignMember($name, $value),
            'taxCategory' => $value instanceof \stdClass ? $this->taxCategory = new \CommercetoolsSDK\DTOs\TaxCategory\ResourceIdentifier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
