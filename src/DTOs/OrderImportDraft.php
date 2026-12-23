<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    OrderImportDraftCustomLineItems, OrderImportDraftItemShippingAddresses, OrderImportDraftLineItems
};
use \CommercetoolsSDK\Enums\{
    InventoryMode, OrderState, Origin, PaymentState, PriceRoundingMode, ShipmentState, TaxCalculationMode,
    TaxRoundingMode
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

    public InventoryMode $inventoryMode;

    public OrderImportDraftItemShippingAddresses $itemShippingAddresses;

    public OrderImportDraftLineItems $lineItems;

    public string $orderNumber;

    public OrderState $orderState;

    public Origin $origin;

    public PaymentInfo $paymentInfo;

    public PaymentState $paymentState;

    public PriceRoundingMode $priceRoundingMode;

    public string $purchaseOrderNumber;

    public ShipmentState $shipmentState;

    public BaseAddress $shippingAddress;

    public ShippingInfoImportDraft $shippingInfo;

    public StateReference $state;

    public StoreResourceIdentifier $store;

    public TaxCalculationMode $taxCalculationMode;

    public TaxRoundingMode $taxRoundingMode;

    public TaxedPriceDraft $taxedPrice;

    #[Required]
    public Money $totalPrice;
}
