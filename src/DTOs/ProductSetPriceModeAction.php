<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ProductPriceMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSetPriceModeAction extends DTO
{
    #[Required]
    public string $action;

    public ProductPriceMode $priceMode;
}
