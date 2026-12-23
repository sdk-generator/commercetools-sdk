<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CustomFieldLocalizedEnumTypeValues;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomFieldLocalizedEnumType extends DTO
{
    #[Required]
    public string $name;

    #[Required]
    public CustomFieldLocalizedEnumTypeValues $values;
}
