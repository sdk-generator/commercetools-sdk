<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ProductAddToCategoryAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public CategoryResourceIdentifier $category;

    #[Pattern('^0\\.[0-9]*[1-9]$')]
    public string $orderHint;

    public bool $staged;
}
