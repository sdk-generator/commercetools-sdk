<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ProductPriceModeEnum;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductPriceModeSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public ProductPriceModeEnum $to;
}
