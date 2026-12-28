<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\RecurringPaymentAllocationArray;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class RecurringPaymentConfiguration extends DTO
{
    #[Required]
    public RecurringPaymentAllocationArray $paymentAllocations;

    #[Wire('paymentStrategy')]
    public const string PAYMENTSTRATEGY = 'Checkout';
}
