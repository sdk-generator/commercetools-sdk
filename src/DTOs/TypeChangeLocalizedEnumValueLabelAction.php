<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TypeChangeLocalizedEnumValueLabelAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $fieldName;

    #[Required]
    public CustomFieldLocalizedEnumValue $value;
}
