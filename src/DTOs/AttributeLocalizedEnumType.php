<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AttributeLocalizedEnumValueArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AttributeLocalizedEnumType extends DTO
{
    #[Required]
    public string $name;

    #[Required]
    public AttributeLocalizedEnumValueArray $values;
}
