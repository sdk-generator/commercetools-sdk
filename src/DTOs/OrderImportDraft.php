<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{BaseAddressArray, CustomLineItemImportDraftArray, LineItemImportDraftArray};
use \CommercetoolsSDK\Enums\{
    CartOrigin, CartPriceRoundingMode, CartTaxRoundingMode, InventoryMode, OrderState, PaymentState, ShipmentState,
    TaxCalculationMode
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

    public CustomLineItemImportDraftArray $customLineItems;

    public string $customerEmail;

    public CustomerGroupResourceIdentifier $customerGroup;

    public string $customerId;

    public InventoryMode $inventoryMode;

    public BaseAddressArray $itemShippingAddresses;

    public LineItemImportDraftArray $lineItems;

    public string $orderNumber;

    public OrderState $orderState;

    public CartOrigin $origin;

    public PaymentInfo $paymentInfo;

    public PaymentState $paymentState;

    public CartPriceRoundingMode $priceRoundingMode;

    public string $purchaseOrderNumber;

    public ShipmentState $shipmentState;

    public BaseAddress $shippingAddress;

    public ShippingInfoImportDraft $shippingInfo;

    public StateReference $state;

    public StoreResourceIdentifier $store;

    public TaxCalculationMode $taxCalculationMode;

    public CartTaxRoundingMode $taxRoundingMode;

    public TaxedPriceDraft $taxedPrice;

    #[Required]
    public Money $totalPrice;
}
