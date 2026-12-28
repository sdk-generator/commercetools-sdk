<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\StackingMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountChangeStackingModeAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public StackingMode $stackingMode;
}
