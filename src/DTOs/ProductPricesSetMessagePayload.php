<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\PriceArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductPricesSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public PriceArray $prices;

    #[Required]
    public bool $staged;

    #[Required]
    public int $variantId;
}
