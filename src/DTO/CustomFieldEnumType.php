<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\CustomFieldEnumTypeValues;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomFieldEnumType extends DTO
{
    #[Required]
    public string $name;

    #[Required]
    public CustomFieldEnumTypeValues $values;
}
