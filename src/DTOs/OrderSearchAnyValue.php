<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\OrderSearchCustomType;
use \SDKRuntime\Attributes\{Format, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class OrderSearchAnyValue extends DTO
{
    #[Format('int32')]
    public int $boost;

    public OrderSearchCustomType $customType;

    #[Required]
    public string $field;

    public bool $caseInsensitive;

    public string $language;

    #[Required, NullableField]
    public mixed $value;
}
