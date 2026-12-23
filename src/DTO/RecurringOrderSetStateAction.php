<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class RecurringOrderSetStateAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['active' => RecurringOrderActive::class, 'canceled' => RecurringOrderCanceled::class, 'expired' => RecurringOrderExpired::class, 'paused' => RecurringOrderPaused::class]), Required]
    public RecurringOrderActive|RecurringOrderCanceled|RecurringOrderExpired|RecurringOrderPaused $recurringOrderState;
}
