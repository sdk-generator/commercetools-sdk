<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\{
    OrderCustomLineItems, OrderDirectDiscounts, OrderDiscountCodes, OrderItemShippingAddresses, OrderLineItems,
    OrderRefusedGifts, OrderReturnInfo, OrderShipping, OrderSyncInfo
};
use \CommercetoolsSDK\Enums\{
    CartOrigin, InventoryMode, OrderState, PaymentState, RoundingMode, ShipmentState, ShippingMode, TaxCalculationMode,
    TaxMode
};
use \SDKRuntime\Attributes\{Discriminator, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Order extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    public string $anonymousId;

    public Address $billingAddress;

    public BusinessUnitKeyReference $businessUnit;

    public CartReference $cart;

    public string $completedAt;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    #[Required]
    public OrderCustomLineItems $customLineItems;

    public string $customerEmail;

    public CustomerGroupReference $customerGroup;

    public string $customerId;

    public OrderDirectDiscounts $directDiscounts;

    public bool $directDiscountsIgnoreCartDiscounts;

    public OrderDiscountCodes $discountCodes;

    public DiscountOnTotalPrice $discountOnTotalPrice;

    #[Discriminator('type', ['BestDeal' => BestDeal::class, 'Stacking' => Stacking::class])]
    public BestDeal|Stacking $discountTypeCombination;

    public InventoryMode $inventoryMode;

    public OrderItemShippingAddresses $itemShippingAddresses;

    public int $lastMessageSequenceNumber;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public OrderLineItems $lineItems;

    public string $locale;

    public string $orderNumber;

    #[Required]
    public OrderState $orderState;

    #[Required]
    public CartOrigin $origin;

    public PaymentInfo $paymentInfo;

    public PaymentState $paymentState;

    public RoundingMode $priceRoundingMode;

    public string $purchaseOrderNumber;

    public QuoteReference $quote;

    public RecurringOrderReference $recurringOrder;

    #[Required]
    public OrderRefusedGifts $refusedGifts;

    public OrderReturnInfo $returnInfo;

    public ShipmentState $shipmentState;

    #[Required]
    public OrderShipping $shipping;

    public Address $shippingAddress;

    public CustomFields $shippingCustomFields;

    public ShippingInfo $shippingInfo;

    public string $shippingKey;

    #[Required]
    public ShippingMode $shippingMode;

    #[Discriminator('type', ['Classification' => ClassificationShippingRateInput::class, 'Score' => ScoreShippingRateInput::class])]
    public ClassificationShippingRateInput|ScoreShippingRateInput $shippingRateInput;

    public StateReference $state;

    public StoreKeyReference $store;

    #[Required]
    public OrderSyncInfo $syncInfo;

    public TaxCalculationMode $taxCalculationMode;

    public TaxMode $taxMode;

    public RoundingMode $taxRoundingMode;

    public TaxedPrice $taxedPrice;

    public TaxedPrice $taxedShippingPrice;

    #[Required]
    public CentPrecisionMoney $totalPrice;
}
