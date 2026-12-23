<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\AttributeGroupSetAttributesActionAttributes;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AttributeGroupSetAttributesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public AttributeGroupSetAttributesActionAttributes $attributes;
}
