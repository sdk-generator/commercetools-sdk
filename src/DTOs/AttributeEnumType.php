<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AttributeEnumTypeValues;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AttributeEnumType extends DTO
{
    #[Required]
    public string $name;

    #[Required]
    public AttributeEnumTypeValues $values;
}
