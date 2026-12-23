<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    LineItemDiscountedPricePerQuantity, LineItemPerMethodTaxRate, LineItemState, LineItemTaxedPricePortions,
    LocalizedString
};
use \CommercetoolsSDK\Enums\{InventoryMode, LineItemLineItemMode, LineItemPriceMode};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LineItem extends DTO
{
    public string $addedAt;

    public CustomFields $custom;

    #[Required]
    public LineItemDiscountedPricePerQuantity $discountedPricePerQuantity;

    public ChannelReference $distributionChannel;

    #[Required]
    public string $id;

    public InventoryMode $inventoryMode;

    public string $key;

    public string $lastModifiedAt;

    #[Required]
    public LineItemLineItemMode $lineItemMode;

    #[Required]
    public LocalizedString $name;

    #[Required]
    public LineItemPerMethodTaxRate $perMethodTaxRate;

    #[Required]
    public Price $price;

    #[Required]
    public LineItemPriceMode $priceMode;

    #[Required]
    public string $productId;

    public string $productKey;

    public LocalizedString $productSlug;

    #[Required]
    public ProductTypeReference $productType;

    #[Required]
    public int $quantity;

    public LineItemRecurrenceInfo $recurrenceInfo;

    public ReservationReference $reservation;

    public ItemShippingDetails $shippingDetails;

    #[Required]
    public LineItemState $state;

    public ChannelReference $supplyChannel;

    public TaxRate $taxRate;

    public TaxedItemPrice $taxedPrice;

    #[Required]
    public LineItemTaxedPricePortions $taxedPricePortions;

    #[Required]
    public CentPrecisionMoney $totalPrice;

    #[Required]
    public ProductVariant $variant;
}
