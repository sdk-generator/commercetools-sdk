<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    QuoteCustomLineItems, QuoteDirectDiscounts, QuoteItemShippingAddresses, QuoteLineItems
};
use \CommercetoolsSDK\Enums\{InventoryMode, QuoteState, RoundingMode, TaxCalculationMode, TaxMode};
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Quote extends DTO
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

    public string $buyerComment;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    #[Required]
    public QuoteCustomLineItems $customLineItems;

    public CustomerReference $customer;

    public CustomerGroupReference $customerGroup;

    public QuoteDirectDiscounts $directDiscounts;

    public bool $directDiscountsIgnoreCartDiscounts;

    public InventoryMode $inventoryMode;

    public QuoteItemShippingAddresses $itemShippingAddresses;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public QuoteLineItems $lineItems;

    public PaymentInfo $paymentInfo;

    #[Required]
    public RoundingMode $priceRoundingMode;

    public string $purchaseOrderNumber;

    #[Required]
    public QuoteRequestReference $quoteRequest;

    #[Required]
    public QuoteState $quoteState;

    public string $sellerComment;

    public Address $shippingAddress;

    public ShippingInfo $shippingInfo;

    #[Discriminator('type', ['Classification' => ClassificationShippingRateInput::class, 'Score' => ScoreShippingRateInput::class])]
    public ClassificationShippingRateInput|ScoreShippingRateInput $shippingRateInput;

    #[Required]
    public StagedQuoteReference $stagedQuote;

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

    public string $validTo;
}
