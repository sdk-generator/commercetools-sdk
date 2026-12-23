<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductPriceDiscountsSetMessagePayloadUpdatedPrices;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductPriceDiscountsSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public ProductPriceDiscountsSetMessagePayloadUpdatedPrices $updatedPrices;
}
