<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\PaymentMethodUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentMethodUpdate extends DTO
{
    #[Required]
    public PaymentMethodUpdateActions $actions;

    #[Required]
    public int $version;
}
