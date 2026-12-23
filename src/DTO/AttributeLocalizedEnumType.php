<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\AttributeLocalizedEnumTypeValues;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AttributeLocalizedEnumType extends DTO
{
    #[Required]
    public string $name;

    #[Required]
    public AttributeLocalizedEnumTypeValues $values;
}
