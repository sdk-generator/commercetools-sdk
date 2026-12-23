<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductTypeUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTypeUpdate extends DTO
{
    #[Required]
    public ProductTypeUpdateActions $actions;

    #[Required]
    public int $version;
}
