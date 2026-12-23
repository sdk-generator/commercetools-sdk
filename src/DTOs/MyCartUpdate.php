<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\MyCartUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyCartUpdate extends DTO
{
    #[Required]
    public MyCartUpdateActions $actions;

    #[Required]
    public int $version;
}
