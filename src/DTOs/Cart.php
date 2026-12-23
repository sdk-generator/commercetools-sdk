<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    CartCustomLineItems, CartDirectDiscounts, CartDiscountCodes, CartItemShippingAddresses, CartLineItems,
    CartRefusedGifts, CartShipping, CartWarnings
};
use \CommercetoolsSDK\DTOs\DiscountTypeCombination\Option2;
use \CommercetoolsSDK\Enums\{
    CartCartState, CartFreezeStrategy, CartInventoryMode, CartOrigin, CartPriceRoundingMode, CartShippingMode,
    CartTaxCalculationMode, CartTaxMode, CartTaxRoundingMode
};
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Pattern, Range, Required};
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
    public CartCartState $cartState;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    #[Required]
    public CartCustomLineItems $customLineItems;

    public string $customerEmail;

    public CustomerGroupReference $customerGroup;

    public string $customerId;

    #[Range(min: 1, max: 365250)]
    public int $deleteDaysAfterLastModification;

    #[Required]
    public CartDirectDiscounts $directDiscounts;

    public bool $directDiscountsIgnoreCartDiscounts;

    #[Required, Items(max: 10)]
    public CartDiscountCodes $discountCodes;

    public DiscountOnTotalPrice $discountOnTotalPrice;

    #[Discriminator('type', ['BestDeal' => BestDeal::class, 'Stacking' => Option2::class])]
    public BestDeal|Option2 $discountTypeCombination;

    public CartFreezeStrategy $freezeStrategy;

    #[Required]
    public CartInventoryMode $inventoryMode;

    #[Required]
    public CartItemShippingAddresses $itemShippingAddresses;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public CartLineItems $lineItems;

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
    public CartRefusedGifts $refusedGifts;

    #[Required]
    public CartShipping $shipping;

    public Address $shippingAddress;

    public CustomFields $shippingCustomFields;

    public ShippingInfo $shippingInfo;

    public string $shippingKey;

    #[Required]
    public CartShippingMode $shippingMode;

    #[Discriminator('type', ['Classification' => ClassificationShippingRateInput::class, 'Score' => ScoreShippingRateInput::class])]
    public ClassificationShippingRateInput|ScoreShippingRateInput $shippingRateInput;

    public StoreKeyReference $store;

    #[Required]
    public CartTaxCalculationMode $taxCalculationMode;

    #[Required]
    public CartTaxMode $taxMode;

    #[Required]
    public CartTaxRoundingMode $taxRoundingMode;

    public TaxedPrice $taxedPrice;

    public TaxedPrice $taxedShippingPrice;

    public int $totalLineItemQuantity;

    #[Required]
    public CentPrecisionMoney $totalPrice;

    public CartWarnings $warnings;
}
