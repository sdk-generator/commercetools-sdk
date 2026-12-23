<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ShoppingListUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ShoppingListUpdate extends DTO
{
    #[Required]
    public ShoppingListUpdateActions $actions;

    #[Required]
    public int $version;
}
