<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    OrderImportDraftCustomLineItems, OrderImportDraftItemShippingAddresses, OrderImportDraftLineItems
};
use \CommercetoolsSDK\Enums\{
    OrderImportDraftInventoryMode, OrderImportDraftOrderState, OrderImportDraftOrigin,
    OrderImportDraftPriceRoundingMode, OrderImportDraftTaxCalculationMode, OrderImportDraftTaxRoundingMode,
    PaymentState, ShipmentState
};
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class OrderImportDraft extends DTO
{
    public BaseAddress $billingAddress;

    public BusinessUnitResourceIdentifier $businessUnit;

    public string $completedAt;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    public CustomFieldsDraft $custom;

    public OrderImportDraftCustomLineItems $customLineItems;

    public string $customerEmail;

    public CustomerGroupResourceIdentifier $customerGroup;

    public string $customerId;

    public OrderImportDraftInventoryMode $inventoryMode;

    public OrderImportDraftItemShippingAddresses $itemShippingAddresses;

    public OrderImportDraftLineItems $lineItems;

    public string $orderNumber;

    public OrderImportDraftOrderState $orderState;

    public OrderImportDraftOrigin $origin;

    public PaymentInfo $paymentInfo;

    public PaymentState $paymentState;

    public OrderImportDraftPriceRoundingMode $priceRoundingMode;

    public string $purchaseOrderNumber;

    public ShipmentState $shipmentState;

    public BaseAddress $shippingAddress;

    public ShippingInfoImportDraft $shippingInfo;

    public StateReference $state;

    public StoreResourceIdentifier $store;

    public OrderImportDraftTaxCalculationMode $taxCalculationMode;

    public OrderImportDraftTaxRoundingMode $taxRoundingMode;

    public TaxedPriceDraft $taxedPrice;

    #[Required]
    public Money $totalPrice;
}
