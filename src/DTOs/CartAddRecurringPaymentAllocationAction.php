<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class CartAddRecurringPaymentAllocationAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['Absolute' => AbsoluteAllocationDraft::class, 'Relative' => RelativeAllocationDraft::class]), Required]
    public AbsoluteAllocationDraft|RelativeAllocationDraft $allocation;

    #[Required]
    public string $id;

    #[Required]
    public PaymentMethodReference $paymentMethod;
}
