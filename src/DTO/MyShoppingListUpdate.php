<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\MyShoppingListUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyShoppingListUpdate extends DTO
{
    #[Required]
    public MyShoppingListUpdateActions $actions;

    #[Required]
    public int $version;
}
