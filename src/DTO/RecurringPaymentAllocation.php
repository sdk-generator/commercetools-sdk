<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class RecurringPaymentAllocation extends DTO
{
    #[Discriminator('type', ['Absolute' => AbsoluteAllocation::class, 'Relative' => RelativeAllocation::class]), Required]
    public AbsoluteAllocation|RelativeAllocation $allocation;

    #[Required]
    public string $id;

    #[Required]
    public PaymentMethodReference $paymentMethod;
}
