<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{LineItemImportDraftState, LocalizedString};
use \CommercetoolsSDK\Enums\InventoryMode;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class LineItemImportDraft extends DTO
{
    public CustomFieldsDraft $custom;

    public ChannelResourceIdentifier $distributionChannel;

    public InventoryMode $inventoryMode;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public LocalizedString $name;

    #[Required]
    public PriceDraft $price;

    public string $productId;

    #[Required]
    public int $quantity;

    public ItemShippingDetailsDraft $shippingDetails;

    public LineItemImportDraftState $state;

    public ChannelResourceIdentifier $supplyChannel;

    public TaxRate $taxRate;

    public TaxedPriceDraft $taxedPrice;

    #[Required]
    public ProductVariantImportDraft $variant;
}
