<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductRemovedFromCategoryMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public CategoryReference $category;

    #[Required]
    public bool $staged;
}
