<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\TextInputHint;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ProductTypeChangeInputHintAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $attributeName;

    #[Required]
    public TextInputHint $newValue;
}
