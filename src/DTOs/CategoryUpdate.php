<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CategoryUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CategoryUpdate extends DTO
{
    #[Required]
    public CategoryUpdateActions $actions;

    #[Required]
    public int $version;
}
