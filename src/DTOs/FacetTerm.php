<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class FacetTerm extends DTO
{
    #[Required]
    public int $count;

    public int $productCount;

    #[Required, NullableField]
    public mixed $term;
}
