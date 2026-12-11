<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

/**
 * A snapshot of an Order at the time it was imported.
 */
final class ImportDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'totalPrice',
    ];

    public \CommercetoolsSDK\DTOs\Base\Address $billingAddress;
    public \CommercetoolsSDK\DTOs\BusinessUnit\ResourceIdentifier $businessUnit;
    /**
     * User-defined date and time for the Order. This value does not influence the `createdAt` or `lastModifiedAt` values of the Order created by the Order Import.
     * Format: date-time
     */
    public string $completedAt;
    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * [Custom Line Items](ctp:api:type:CustomLineItems) to add to the Cart.
     *
     * If not specified, `lineItems` must not be empty.
     */
    public \CommercetoolsSDK\Collections\Custom\LineItemImportDraftArray $customLineItems;
    /**
     * The Email address of the Customer the Order belongs to. Can be used instead of `customerId` when no check against existing [Customers](ctp:api:type:Customer) is required.
     */
    public string $customerEmail;
    public \CommercetoolsSDK\DTOs\Customer\GroupResourceIdentifier $customerGroup;
    /**
     * The `id` of the [Customer](ctp:api:type:Customer) the Order belongs to.
     */
    public string $customerId;
    /**
     * Determines how stock quantities are tracked for Line Items in the Cart.
     */
    public \CommercetoolsSDK\Enums\InventoryModeEnum $inventoryMode;
    /**
     * Addresses for Orders with multiple shipping addresses. Addresses must include a value for `key`.
     */
    public \CommercetoolsSDK\Collections\Base\AddressArray $itemShippingAddresses;
    /**
     * [Line Items](ctp:api:type:LineItems) to add to the Order.
     *
     * If not specified, `customLineItems` must not be empty.
     */
    public \CommercetoolsSDK\Collections\LineItem\ImportDraftArray $lineItems;
    /**
     * User-defined identifier of the Order. Must be unique across a Project.
     * Once set, the value cannot be changed.
     */
    public string $orderNumber;
    /**
     * Current status of the Order.
     */
    public \CommercetoolsSDK\Enums\State\OrderEnum $orderState;
    /**
     * Indicates the origin of the Order.
     */
    public \CommercetoolsSDK\Enums\OriginEnum $origin;
    public \CommercetoolsSDK\DTOs\Payment\Info $paymentInfo;
    public \CommercetoolsSDK\Enums\State\PaymentEnum $paymentState;
    /**
     * Determines how the total prices on [LineItems](ctp:api:type:LineItem) and [CustomLineItems](ctp:api:type:CustomLineItem) are rounded when calculated.
     */
    public \CommercetoolsSDK\Enums\RoundingModeEnum $priceRoundingMode;
    /**
     * User-defined identifier for a purchase Order.
     */
    public string $purchaseOrderNumber;
    public \CommercetoolsSDK\Enums\ShipmentStateEnum $shipmentState;
    public \CommercetoolsSDK\DTOs\Base\Address $shippingAddress;
    public \CommercetoolsSDK\DTOs\ShippingInfoImportDraft $shippingInfo;
    public \CommercetoolsSDK\DTOs\State\Reference $state;
    public \CommercetoolsSDK\DTOs\Store\ResourceIdentifier $store;
    /**
     * Determines how taxes are calculated for `taxedPrice`.
     */
    public \CommercetoolsSDK\Enums\TaxCalculationModeEnum $taxCalculationMode;
    /**
     * Determines how monetary values are rounded when calculating taxes for `taxedPrice`.
     */
    public \CommercetoolsSDK\Enums\RoundingModeEnum $taxRoundingMode;
    public \CommercetoolsSDK\DTOs\Taxed\PriceDraft $taxedPrice;
    public \CommercetoolsSDK\DTOs\Money $totalPrice;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'billingAddress' => $value instanceof \stdClass ? $this->billingAddress = new \CommercetoolsSDK\DTOs\Base\Address($value) : parent::assignMember($name, $value),
            'completedAt' => is_string($value) ? $this->completedAt = $value : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'customLineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->customLineItems = new \CommercetoolsSDK\Collections\Custom\LineItemImportDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Custom\LineItemImportDraft::class)) : parent::assignMember($name, $value),
            'customerEmail' => is_string($value) ? $this->customerEmail = $value : parent::assignMember($name, $value),
            'customerId' => is_string($value) ? $this->customerId = $value : parent::assignMember($name, $value),
            'inventoryMode' => is_string($value) ? $this->inventoryMode = \CommercetoolsSDK\Enums\InventoryModeEnum::from($value) : parent::assignMember($name, $value),
            'itemShippingAddresses' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->itemShippingAddresses = new \CommercetoolsSDK\Collections\Base\AddressArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Base\Address::class)) : parent::assignMember($name, $value),
            'lineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->lineItems = new \CommercetoolsSDK\Collections\LineItem\ImportDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\LineItem\ImportDraft::class)) : parent::assignMember($name, $value),
            'orderNumber' => is_string($value) ? $this->orderNumber = $value : parent::assignMember($name, $value),
            'orderState' => is_string($value) ? $this->orderState = \CommercetoolsSDK\Enums\State\OrderEnum::from($value) : parent::assignMember($name, $value),
            'origin' => is_string($value) ? $this->origin = \CommercetoolsSDK\Enums\OriginEnum::from($value) : parent::assignMember($name, $value),
            'paymentInfo' => $value instanceof \stdClass ? $this->paymentInfo = new \CommercetoolsSDK\DTOs\Payment\Info($value) : parent::assignMember($name, $value),
            'paymentState' => is_string($value) ? $this->paymentState = \CommercetoolsSDK\Enums\State\PaymentEnum::from($value) : parent::assignMember($name, $value),
            'priceRoundingMode' => is_string($value) ? $this->priceRoundingMode = \CommercetoolsSDK\Enums\RoundingModeEnum::from($value) : parent::assignMember($name, $value),
            'purchaseOrderNumber' => is_string($value) ? $this->purchaseOrderNumber = $value : parent::assignMember($name, $value),
            'shipmentState' => is_string($value) ? $this->shipmentState = \CommercetoolsSDK\Enums\ShipmentStateEnum::from($value) : parent::assignMember($name, $value),
            'shippingAddress' => $value instanceof \stdClass ? $this->shippingAddress = new \CommercetoolsSDK\DTOs\Base\Address($value) : parent::assignMember($name, $value),
            'shippingInfo' => $value instanceof \stdClass ? $this->shippingInfo = new \CommercetoolsSDK\DTOs\ShippingInfoImportDraft($value) : parent::assignMember($name, $value),
            'taxCalculationMode' => is_string($value) ? $this->taxCalculationMode = \CommercetoolsSDK\Enums\TaxCalculationModeEnum::from($value) : parent::assignMember($name, $value),
            'taxRoundingMode' => is_string($value) ? $this->taxRoundingMode = \CommercetoolsSDK\Enums\RoundingModeEnum::from($value) : parent::assignMember($name, $value),
            'taxedPrice' => $value instanceof \stdClass ? $this->taxedPrice = new \CommercetoolsSDK\DTOs\Taxed\PriceDraft($value) : parent::assignMember($name, $value),
            'totalPrice' => $value instanceof \stdClass ? $this->totalPrice = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
