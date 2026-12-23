<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ShippingRateTierType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class CartScoreTier extends DTO
{
    #[Required]
    public ShippingRateTierType $type;

    public bool $isMatching;

    public Money $price;

    public PriceFunction $priceFunction;

    #[Required, Format('int32')]
    public int $score;
}
