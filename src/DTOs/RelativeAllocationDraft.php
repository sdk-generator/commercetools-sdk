<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class RelativeAllocationDraft extends DTO
{
    #[Required]
    public string $type;

    #[Required, Format('int32'), Range(min: 1, max: 100)]
    public int $percentage;
}
