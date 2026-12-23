<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\VariantAttributesVariantAttributes;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantAttributesVariant extends DTO
{
    #[Required]
    public VariantAttributesVariantAttributes $attributes;

    public VariantAttributesAvailability $availability;

    #[Required]
    public string $id;

    public string $key;

    public string $sku;
}
