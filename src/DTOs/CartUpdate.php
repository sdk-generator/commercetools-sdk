<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CartUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartUpdate extends DTO
{
    #[Required]
    public CartUpdateActions $actions;

    #[Required]
    public int $version;
}
