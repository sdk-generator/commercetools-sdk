<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\RecurringPaymentConfigurationDraftPaymentAllocations;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class RecurringPaymentConfigurationDraft extends DTO
{
    #[Required]
    public RecurringPaymentConfigurationDraftPaymentAllocations $paymentAllocations;

    #[Wire('paymentStrategy')]
    public const string PAYMENTSTRATEGY = 'Checkout';
}
