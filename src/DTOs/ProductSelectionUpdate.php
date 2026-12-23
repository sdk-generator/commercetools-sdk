<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductSelectionUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSelectionUpdate extends DTO
{
    #[Required]
    public ProductSelectionUpdateActions $actions;

    #[Required]
    public int $version;
}
