<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\InventoryEntryUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InventoryEntryUpdate extends DTO
{
    #[Required]
    public InventoryEntryUpdateActions $actions;

    #[Required]
    public int $version;
}
