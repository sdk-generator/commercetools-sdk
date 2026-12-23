<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountValueGiftLineItemDraft extends DTO
{
    #[Required]
    public string $type;

    public ChannelResourceIdentifier $distributionChannel;

    #[Required]
    public ProductResourceIdentifier $product;

    public ChannelResourceIdentifier $supplyChannel;

    #[Required]
    public int $variantId;
}
