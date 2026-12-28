<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class MyShoppingListSetDeleteDaysAfterLastModificationAction extends DTO
{
    #[Required]
    public string $action;

    #[Range(min: 1, max: 365250)]
    public int $deleteDaysAfterLastModification;
}
