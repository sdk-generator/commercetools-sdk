<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductUpdate extends DTO
{
    #[Required]
    public ProductUpdateActions $actions;

    #[Required]
    public int $version;
}
