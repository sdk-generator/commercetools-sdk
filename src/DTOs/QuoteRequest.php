<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    QuoteRequestCustomLineItems, QuoteRequestDirectDiscounts, QuoteRequestItemShippingAddresses, QuoteRequestLineItems
};
use \CommercetoolsSDK\Enums\{InventoryMode, QuoteRequestState, RoundingMode, TaxCalculationMode, TaxMode};
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class QuoteRequest extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    public Address $billingAddress;

    public BusinessUnitKeyReference $businessUnit;

    public CartReference $cart;

    public string $comment;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    #[Required]
    public QuoteRequestCustomLineItems $customLineItems;

    #[Required]
    public CustomerReference $customer;

    public CustomerGroupReference $customerGroup;

    public QuoteRequestDirectDiscounts $directDiscounts;

    public bool $directDiscountsIgnoreCartDiscounts;

    public InventoryMode $inventoryMode;

    public QuoteRequestItemShippingAddresses $itemShippingAddresses;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public QuoteRequestLineItems $lineItems;

    public PaymentInfo $paymentInfo;

    #[Required]
    public RoundingMode $priceRoundingMode;

    public string $purchaseOrderNumber;

    #[Required]
    public QuoteRequestState $quoteRequestState;

    public Address $shippingAddress;

    public ShippingInfo $shippingInfo;

    #[Discriminator('type', ['Classification' => ClassificationShippingRateInput::class, 'Score' => ScoreShippingRateInput::class])]
    public ClassificationShippingRateInput|ScoreShippingRateInput $shippingRateInput;

    public StateReference $state;

    public StoreKeyReference $store;

    #[Required]
    public TaxCalculationMode $taxCalculationMode;

    #[Required]
    public TaxMode $taxMode;

    #[Required]
    public RoundingMode $taxRoundingMode;

    public TaxedPrice $taxedPrice;

    #[Discriminator('type', ['centPrecision' => CentPrecisionMoney::class, 'highPrecision' => HighPrecisionMoney::class]), Required]
    public HighPrecisionMoney|CentPrecisionMoney $totalPrice;
}
