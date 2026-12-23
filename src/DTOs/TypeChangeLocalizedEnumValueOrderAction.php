<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TypeChangeLocalizedEnumValueOrderAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $fieldName;

    #[Required]
    public Strings $keys;
}
