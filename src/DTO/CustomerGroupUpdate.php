<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\CustomerGroupUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerGroupUpdate extends DTO
{
    #[Required]
    public CustomerGroupUpdateActions $actions;

    #[Required]
    public int $version;
}
