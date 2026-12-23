<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductTailoringUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringUpdate extends DTO
{
    #[Required]
    public ProductTailoringUpdateActions $actions;

    #[Required]
    public int $version;
}
