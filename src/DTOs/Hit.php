<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Hit extends DTO
{
    #[Required]
    public string $id;

    #[Range(min: 0.0, max: 1.0)]
    public float $relevance;

    #[Required]
    public int $version;
}
