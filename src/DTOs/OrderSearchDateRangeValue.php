<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\OrderSearchCustomType;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class OrderSearchDateRangeValue extends DTO
{
    #[Format('int32')]
    public int $boost;

    public OrderSearchCustomType $customType;

    #[Required]
    public string $field;

    public string $gte;

    public string $lte;
}
