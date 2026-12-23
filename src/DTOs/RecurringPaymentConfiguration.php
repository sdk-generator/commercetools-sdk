<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\RecurringPaymentConfigurationPaymentAllocations;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class RecurringPaymentConfiguration extends DTO
{
    #[Required]
    public RecurringPaymentConfigurationPaymentAllocations $paymentAllocations;

    #[Wire('paymentStrategy')]
    public const string PAYMENTSTRATEGY = 'Checkout';
}
