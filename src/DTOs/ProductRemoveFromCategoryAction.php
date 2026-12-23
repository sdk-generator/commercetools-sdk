<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductRemoveFromCategoryAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public CategoryResourceIdentifier $category;

    public bool $staged;
}
