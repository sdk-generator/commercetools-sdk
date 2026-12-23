<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantAttributesAttributeMetadata extends DTO
{
    #[Required]
    public LocalizedString $label;

    #[Required]
    public string $name;

    #[Required]
    public string $type;
}
