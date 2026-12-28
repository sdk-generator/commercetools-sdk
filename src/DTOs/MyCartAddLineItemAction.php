<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MyCartAddLineItemAction extends DTO
{
    #[Required]
    public string $action;

    public string $addedAt;

    public CustomFieldsDraft $custom;

    public ChannelResourceIdentifier $distributionChannel;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    public string $productId;

    public int $quantity;

    public LineItemRecurrenceInfoDraft $recurrenceInfo;

    public ItemShippingDetailsDraft $shippingDetails;

    public string $sku;

    public ChannelResourceIdentifier $supplyChannel;

    public int $variantId;
}
