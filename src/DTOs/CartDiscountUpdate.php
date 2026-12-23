<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CartDiscountUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountUpdate extends DTO
{
    #[Required]
    public CartDiscountUpdateActions $actions;

    #[Required]
    public int $version;
}
