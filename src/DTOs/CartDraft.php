<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    CartDraftCustomLineItems, CartDraftCustomShipping, CartDraftItemShippingAddresses, CartDraftLineItems,
    CartDraftShipping, Strings
};
use \CommercetoolsSDK\Enums\{
    CartDraftInventoryMode, CartDraftOrigin, CartDraftShippingMode, CartDraftTaxCalculationMode, CartDraftTaxMode,
    CartDraftTaxRoundingMode, RoundingMode
};
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class CartDraft extends DTO
{
    public string $anonymousId;

    public BaseAddress $billingAddress;

    public BusinessUnitResourceIdentifier $businessUnit;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    #[Required, Pattern('^[A-Z]{3}0?$')]
    public string $currency;

    public CustomFieldsDraft $custom;

    public CartDraftCustomLineItems $customLineItems;

    public CartDraftCustomShipping $customShipping;

    public string $customerEmail;

    public CustomerGroupResourceIdentifier $customerGroup;

    public string $customerId;

    #[Range(min: 1, max: 365250)]
    public int $deleteDaysAfterLastModification;

    public bool $directDiscountsIgnoreCartDiscounts;

    public Strings $discountCodes;

    public ExternalTaxRateDraft $externalTaxRateForShippingMethod;

    public CartDraftInventoryMode $inventoryMode;

    public CartDraftItemShippingAddresses $itemShippingAddresses;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public CartDraftLineItems $lineItems;

    public string $locale;

    public CartDraftOrigin $origin;

    public RoundingMode $priceRoundingMode;

    public string $purchaseOrderNumber;

    public CartDraftShipping $shipping;

    public BaseAddress $shippingAddress;

    public ShippingMethodResourceIdentifier $shippingMethod;

    public CartDraftShippingMode $shippingMode;

    #[Discriminator('type', ['Classification' => ClassificationShippingRateInputDraft::class, 'Score' => ScoreShippingRateInputDraft::class])]
    public ClassificationShippingRateInputDraft|ScoreShippingRateInputDraft $shippingRateInput;

    public StoreResourceIdentifier $store;

    public CartDraftTaxCalculationMode $taxCalculationMode;

    public CartDraftTaxMode $taxMode;

    public CartDraftTaxRoundingMode $taxRoundingMode;
}
