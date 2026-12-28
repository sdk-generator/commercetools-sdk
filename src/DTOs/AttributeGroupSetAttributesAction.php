<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AttributeReferenceArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AttributeGroupSetAttributesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public AttributeReferenceArray $attributes;
}
