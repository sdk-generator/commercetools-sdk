<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductDiscountUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductDiscountUpdate extends DTO
{
    #[Required]
    public ProductDiscountUpdateActions $actions;

    #[Required]
    public int $version;
}
