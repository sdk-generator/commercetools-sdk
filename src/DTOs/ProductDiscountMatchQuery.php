<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ProductDiscountMatchQuery extends DTO
{
    #[Required]
    public QueryPrice $price;

    #[Required]
    public string $productId;

    #[Required]
    public bool $staged;

    #[Required, Format('int32')]
    public int $variantId;
}
