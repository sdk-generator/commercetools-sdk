<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\CartFreezeCartActionStrategy;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartFreezeCartAction extends DTO
{
    #[Required]
    public string $action;

    public CartFreezeCartActionStrategy $strategy;
}
