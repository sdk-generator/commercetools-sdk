<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class AddShippingMethodAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'shippingAddress',
        'shippingKey',
        'shippingMethod',
    ];

    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * Deliveries to be shipped with the referenced Shipping Method.
     */
    public \CommercetoolsSDK\Collections\Delivery\DraftArray $deliveries;
    public \CommercetoolsSDK\DTOs\EstimatedDelivery $estimatedDelivery;
    public \CommercetoolsSDK\DTOs\External\TaxRateDraft $externalTaxRate;
    public \CommercetoolsSDK\DTOs\Base\Address $shippingAddress;
    /**
     * User-defined identifier for the [Shipping](ctp:api:type:Shipping) that must be unique across the Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public string $shippingKey;
    public \CommercetoolsSDK\DTOs\ShippingMethod\ResourceIdentifier $shippingMethod;
    public \CommercetoolsSDK\DTOs\ShippingRateInputDraft $shippingRateInput;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'deliveries' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->deliveries = new \CommercetoolsSDK\Collections\Delivery\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Delivery\Draft::class)) : parent::assignMember($name, $value),
            'estimatedDelivery' => $value instanceof \stdClass ? $this->estimatedDelivery = new \CommercetoolsSDK\DTOs\EstimatedDelivery($value) : parent::assignMember($name, $value),
            'externalTaxRate' => $value instanceof \stdClass ? $this->externalTaxRate = new \CommercetoolsSDK\DTOs\External\TaxRateDraft($value) : parent::assignMember($name, $value),
            'shippingAddress' => $value instanceof \stdClass ? $this->shippingAddress = new \CommercetoolsSDK\DTOs\Base\Address($value) : parent::assignMember($name, $value),
            'shippingKey' => is_string($value) ? $this->shippingKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
