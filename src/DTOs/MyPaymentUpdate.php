<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\MyPaymentUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyPaymentUpdate extends DTO
{
    #[Required]
    public MyPaymentUpdateActions $actions;

    #[Required]
    public int $version;
}
