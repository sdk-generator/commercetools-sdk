<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetResultCount extends DTO
{
    #[Required]
    public string $name;

    #[Required]
    public int $value;
}
