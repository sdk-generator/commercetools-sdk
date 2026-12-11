<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class FromQuoteDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'quote',
        'version',
    ];

    /**
     * User-defined identifier for the Order that is unique across a Project.
     * Once set, the value cannot be changed.
     */
    public string $orderNumber;
    /**
     * Current status for the Order.
     */
    public \CommercetoolsSDK\Enums\State\OrderEnum $orderState;
    public \CommercetoolsSDK\Enums\State\PaymentEnum $paymentState;
    public \CommercetoolsSDK\DTOs\Quote\ResourceIdentifier $quote;
    /**
     * Whether the `quoteState` of the referenced [Quote](ctp:api:type:Quote) will be set to `Accepted`.
     */
    public bool $quoteStateToAccepted;
    public \CommercetoolsSDK\Enums\ShipmentStateEnum $shipmentState;
    public \CommercetoolsSDK\DTOs\State\ResourceIdentifier $state;
    /**
     * `version` of the [Quote](ctp:api:type:Quote) from which the Order is created.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'orderNumber' => is_string($value) ? $this->orderNumber = $value : parent::assignMember($name, $value),
            'orderState' => is_string($value) ? $this->orderState = \CommercetoolsSDK\Enums\State\OrderEnum::from($value) : parent::assignMember($name, $value),
            'paymentState' => is_string($value) ? $this->paymentState = \CommercetoolsSDK\Enums\State\PaymentEnum::from($value) : parent::assignMember($name, $value),
            'quoteStateToAccepted' => is_bool($value) ? $this->quoteStateToAccepted = $value : parent::assignMember($name, $value),
            'shipmentState' => is_string($value) ? $this->shipmentState = \CommercetoolsSDK\Enums\ShipmentStateEnum::from($value) : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
