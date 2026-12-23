<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\PaymentInfoPayments;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentInfo extends DTO
{
    #[Required]
    public PaymentInfoPayments $payments;
}
