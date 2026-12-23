<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class PaymentAllocationDraft extends DTO
{
    #[Discriminator('type', ['Absolute' => AbsoluteAllocationDraft::class, 'Relative' => RelativeAllocationDraft::class]), Required]
    public AbsoluteAllocationDraft|RelativeAllocationDraft $allocation;

    #[Required]
    public string $id;

    #[Required]
    public PaymentMethodReference $paymentMethod;
}
