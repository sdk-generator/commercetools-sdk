<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSelectionSettingDraft extends DTO
{
    public bool $active;

    #[Required]
    public ProductSelectionResourceIdentifier $productSelection;
}
