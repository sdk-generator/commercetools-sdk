<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CartAddLineItemActionPerMethodExternalTaxRate;
use \CommercetoolsSDK\Enums\InventoryMode;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CartAddLineItemAction extends DTO
{
    #[Required]
    public string $action;

    public string $addedAt;

    public CustomFieldsDraft $custom;

    public ChannelResourceIdentifier $distributionChannel;

    public Money $externalPrice;

    public ExternalTaxRateDraft $externalTaxRate;

    public ExternalLineItemTotalPrice $externalTotalPrice;

    public InventoryMode $inventoryMode;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    public CartAddLineItemActionPerMethodExternalTaxRate $perMethodExternalTaxRate;

    public string $productId;

    public int $quantity;

    public LineItemRecurrenceInfoDraft $recurrenceInfo;

    public ItemShippingDetailsDraft $shippingDetails;

    public string $sku;

    public ChannelResourceIdentifier $supplyChannel;

    public int $variantId;
}
