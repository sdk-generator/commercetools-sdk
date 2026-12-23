<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetResultStats extends DTO
{
    #[Required]
    public string $name;

    #[Required]
    public int $count;

    #[Required, NullableField]
    public mixed $max;

    public mixed $mean;

    #[Required, NullableField]
    public mixed $min;

    public mixed $sum;
}
