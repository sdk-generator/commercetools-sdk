<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    AddressArray, CartDiscountReferenceArray, CustomLineItemArray, DirectDiscountArray, DiscountCodeInfoArray,
    LineItemArray, ShippingArray
};
use \CommercetoolsSDK\Collections\Cart\Warnings;
use \CommercetoolsSDK\DTOs\DiscountTypeCombination\Option2;
use \CommercetoolsSDK\Enums\{
    CartOrigin, CartPriceRoundingMode, CartState, CartTaxRoundingMode, FreezeStrategy, InventoryMode, ShippingMode,
    TaxCalculationMode, TaxMode
};
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class Cart extends DTO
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

    #[Required]
    public CartState $cartState;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    #[Required]
    public CustomLineItemArray $customLineItems;

    public string $customerEmail;

    public CustomerGroupReference $customerGroup;

    public string $customerId;

    #[Range(min: 1, max: 365250)]
    public int $deleteDaysAfterLastModification;

    #[Required]
    public DirectDiscountArray $directDiscounts;

    public bool $directDiscountsIgnoreCartDiscounts;

    #[Required, Length(max: 10)]
    public DiscountCodeInfoArray $discountCodes;

    public DiscountOnTotalPrice $discountOnTotalPrice;

    #[Discriminator('type', ['BestDeal' => BestDeal::class, 'Stacking' => Option2::class])]
    public BestDeal|Option2 $discountTypeCombination;

    public FreezeStrategy $freezeStrategy;

    #[Required]
    public InventoryMode $inventoryMode;

    #[Required]
    public AddressArray $itemShippingAddresses;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public LineItemArray $lineItems;

    public string $locale;

    public CartLock $lock;

    #[Required]
    public CartOrigin $origin;

    public PaymentInfo $paymentInfo;

    #[Required]
    public CartPriceRoundingMode $priceRoundingMode;

    public string $purchaseOrderNumber;

    public RecurringPaymentConfiguration $recurringPaymentConfiguration;

    #[Required]
    public CartDiscountReferenceArray $refusedGifts;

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

    public StoreKeyReference $store;

    #[Required]
    public TaxCalculationMode $taxCalculationMode;

    #[Required]
    public TaxMode $taxMode;

    #[Required]
    public CartTaxRoundingMode $taxRoundingMode;

    public TaxedPrice $taxedPrice;

    public TaxedPrice $taxedShippingPrice;

    public int $totalLineItemQuantity;

    #[Required]
    public CentPrecisionMoney $totalPrice;

    public Warnings $warnings;
}
