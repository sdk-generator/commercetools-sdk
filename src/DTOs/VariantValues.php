<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{VariantValuesAttributes, VariantValuesPrices};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantValues extends DTO
{
    #[Required]
    public VariantValuesAttributes $attributes;

    #[Required]
    public VariantValuesPrices $prices;

    public string $sku;
}
