<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CustomerUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerUpdate extends DTO
{
    #[Required]
    public CustomerUpdateActions $actions;

    #[Required]
    public int $version;
}
