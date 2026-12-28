<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSelectionSetting extends DTO
{
    #[Required]
    public bool $active;

    #[Required]
    public ProductSelectionReference $productSelection;
}
