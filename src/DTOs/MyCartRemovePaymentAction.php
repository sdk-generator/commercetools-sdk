<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyCartRemovePaymentAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public PaymentResourceIdentifier $payment;
}
