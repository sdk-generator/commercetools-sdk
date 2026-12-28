<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class DayOfMonthScheduleDraft extends DTO
{
    #[Required]
    public string $type;

    #[Required, Format('int32'), Range(min: 1, max: 31)]
    public int $day;
}
