<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\TypeTextInputHint;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TypeChangeInputHintAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $fieldName;

    #[Required]
    public TypeTextInputHint $inputHint;
}
