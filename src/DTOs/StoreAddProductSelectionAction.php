<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StoreAddProductSelectionAction extends DTO
{
    #[Required]
    public string $action;

    public bool $active;

    #[Required]
    public ProductSelectionResourceIdentifier $productSelection;
}
