<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    OrderCustomLineItems, OrderDirectDiscounts, OrderDiscountCodes, OrderItemShippingAddresses, OrderLineItems,
    OrderRefusedGifts, OrderReturnInfo, OrderShipping, OrderSyncInfo
};
use \CommercetoolsSDK\DTOs\DiscountTypeCombination\Option2;
use \CommercetoolsSDK\Enums\{
    OrderInventoryMode, OrderOrigin, OrderPriceRoundingMode, OrderShippingMode, OrderState, OrderTaxCalculationMode,
    OrderTaxMode, OrderTaxRoundingMode, PaymentState, ShipmentState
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

    #[Discriminator('type', ['BestDeal' => BestDeal::class, 'Stacking' => Option2::class])]
    public BestDeal|Option2 $discountTypeCombination;

    public OrderInventoryMode $inventoryMode;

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
    public OrderOrigin $origin;

    public PaymentInfo $paymentInfo;

    public PaymentState $paymentState;

    public OrderPriceRoundingMode $priceRoundingMode;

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
    public OrderShippingMode $shippingMode;

    #[Discriminator('type', ['Classification' => ClassificationShippingRateInput::class, 'Score' => ScoreShippingRateInput::class])]
    public ClassificationShippingRateInput|ScoreShippingRateInput $shippingRateInput;

    public StateReference $state;

    public StoreKeyReference $store;

    #[Required]
    public OrderSyncInfo $syncInfo;

    public OrderTaxCalculationMode $taxCalculationMode;

    public OrderTaxMode $taxMode;

    public OrderTaxRoundingMode $taxRoundingMode;

    public TaxedPrice $taxedPrice;

    public TaxedPrice $taxedShippingPrice;

    #[Required]
    public CentPrecisionMoney $totalPrice;
}
