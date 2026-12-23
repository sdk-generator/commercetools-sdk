<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    CustomLineItemDiscountedPricePerQuantity, CustomLineItemPerMethodTaxRate, CustomLineItemState,
    CustomLineItemTaxedPricePortions, LocalizedString
};
use \CommercetoolsSDK\Enums\CustomLineItemPriceMode;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class CustomLineItem extends DTO
{
    public CustomFields $custom;

    #[Required]
    public CustomLineItemDiscountedPricePerQuantity $discountedPricePerQuantity;

    #[Required]
    public string $id;

    public string $key;

    #[Discriminator('type', ['centPrecision' => CentPrecisionMoney::class, 'highPrecision' => HighPrecisionMoney::class]), Required]
    public HighPrecisionMoney|CentPrecisionMoney $money;

    #[Required]
    public LocalizedString $name;

    #[Required]
    public CustomLineItemPerMethodTaxRate $perMethodTaxRate;

    #[Required]
    public CustomLineItemPriceMode $priceMode;

    #[Required]
    public int $quantity;

    public CustomLineItemRecurrenceInfo $recurrenceInfo;

    public ItemShippingDetails $shippingDetails;

    #[Required]
    public string $slug;

    #[Required]
    public CustomLineItemState $state;

    public TaxCategoryReference $taxCategory;

    public TaxRate $taxRate;

    public TaxedItemPrice $taxedPrice;

    #[Required]
    public CustomLineItemTaxedPricePortions $taxedPricePortions;

    #[Required]
    public CentPrecisionMoney $totalPrice;
}
