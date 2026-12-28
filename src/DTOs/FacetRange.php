<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FacetRange extends DTO
{
    #[Required]
    public int $count;

    #[Required]
    public float $from;

    #[Required]
    public string $fromStr;

    #[Required]
    public float $max;

    #[Required]
    public float $mean;

    #[Required]
    public float $min;

    public int $productCount;

    #[Required]
    public float $to;

    #[Required]
    public string $toStr;

    #[Required]
    public float $total;
}
