<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AttributeArray, PriceDraftArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantValues extends DTO
{
    #[Required]
    public AttributeArray $attributes;

    #[Required]
    public PriceDraftArray $prices;

    public string $sku;
}
