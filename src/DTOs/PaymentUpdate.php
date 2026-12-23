<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\PaymentUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentUpdate extends DTO
{
    #[Required]
    public PaymentUpdateActions $actions;

    #[Required]
    public int $version;
}
