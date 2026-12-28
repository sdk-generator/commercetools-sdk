<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AttributeArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantSetAttributesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public AttributeArray $attributes;

    public bool $staged;
}
