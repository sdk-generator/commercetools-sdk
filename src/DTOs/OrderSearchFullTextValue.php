<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\{OrderSearchCustomType, OrderSearchMatchType};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class OrderSearchFullTextValue extends DTO
{
    #[Format('int32')]
    public int $boost;

    public OrderSearchCustomType $customType;

    #[Required]
    public string $field;

    public string $language;

    public OrderSearchMatchType $mustMatch;

    #[Required]
    public string $value;
}
