<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AttributeArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantAttributesVariant extends DTO
{
    #[Required]
    public AttributeArray $attributes;

    public VariantAttributesAvailability $availability;

    #[Required]
    public string $id;

    public string $key;

    public string $sku;
}
