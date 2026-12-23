<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountValueGiftLineItem extends DTO
{
    #[Required]
    public string $type;

    public ChannelReference $distributionChannel;

    #[Required]
    public ProductReference $product;

    public ChannelReference $supplyChannel;

    #[Required]
    public int $variantId;
}
