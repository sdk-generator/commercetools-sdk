<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CartDiscountUpdate\Actions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountUpdate extends DTO
{
    #[Required]
    public Actions $actions;

    #[Required]
    public int $version;
}
