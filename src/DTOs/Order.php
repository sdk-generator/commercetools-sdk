<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    AddressArray, CartDiscountReferenceArray, CustomLineItemArray, DirectDiscountArray, DiscountCodeInfoArray,
    LineItemArray, ReturnInfoArray, ShippingArray, SyncInfoArray
};
use \CommercetoolsSDK\DTOs\DiscountTypeCombination\Option2;
use \CommercetoolsSDK\Enums\{
    CartOrigin, CartPriceRoundingMode, CartTaxRoundingMode, InventoryMode, OrderState, PaymentState, ShipmentState,
    ShippingMode, TaxCalculationMode, TaxMode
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
    public CustomLineItemArray $customLineItems;

    public string $customerEmail;

    public CustomerGroupReference $customerGroup;

    public string $customerId;

    public DirectDiscountArray $directDiscounts;

    public bool $directDiscountsIgnoreCartDiscounts;

    public DiscountCodeInfoArray $discountCodes;

    public DiscountOnTotalPrice $discountOnTotalPrice;

    #[Discriminator('type', ['BestDeal' => BestDeal::class, 'Stacking' => Option2::class])]
    public BestDeal|Option2 $discountTypeCombination;

    public InventoryMode $inventoryMode;

    public AddressArray $itemShippingAddresses;

    public int $lastMessageSequenceNumber;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public LineItemArray $lineItems;

    public string $locale;

    public string $orderNumber;

    #[Required]
    public OrderState $orderState;

    #[Required]
    public CartOrigin $origin;

    public PaymentInfo $paymentInfo;

    public PaymentState $paymentState;

    public CartPriceRoundingMode $priceRoundingMode;

    public string $purchaseOrderNumber;

    public QuoteReference $quote;

    public RecurringOrderReference $recurringOrder;

    #[Required]
    public CartDiscountReferenceArray $refusedGifts;

    public ReturnInfoArray $returnInfo;

    public ShipmentState $shipmentState;

    #[Required]
    public ShippingArray $shipping;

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
    public SyncInfoArray $syncInfo;

    public TaxCalculationMode $taxCalculationMode;

    public TaxMode $taxMode;

    public CartTaxRoundingMode $taxRoundingMode;

    public TaxedPrice $taxedPrice;

    public TaxedPrice $taxedShippingPrice;

    #[Required]
    public CentPrecisionMoney $totalPrice;
}
