<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\Strategy;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartFreezeCartAction extends DTO
{
    #[Required]
    public string $action;

    public Strategy $strategy;
}
