<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\MyCustomerUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyCustomerUpdate extends DTO
{
    #[Required]
    public MyCustomerUpdateActions $actions;

    #[Required]
    public int $version;
}
