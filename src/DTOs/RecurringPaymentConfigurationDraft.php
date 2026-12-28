<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\PaymentAllocationDraftArray;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class RecurringPaymentConfigurationDraft extends DTO
{
    #[Required]
    public PaymentAllocationDraftArray $paymentAllocations;

    #[Wire('paymentStrategy')]
    public const string PAYMENTSTRATEGY = 'Checkout';
}
