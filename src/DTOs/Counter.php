<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Counter extends DTO
{
    #[Required]
    public string $type;

    public string $lastSkippedAt;

    #[Required]
    public int $skipped;

    #[Required]
    public int $totalToSkip;
}
