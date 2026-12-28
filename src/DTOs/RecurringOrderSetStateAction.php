<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\DTOs\RecurringOrderStateDraft\{Option3, Option4};
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class RecurringOrderSetStateAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['active' => RecurringOrderActive::class, 'canceled' => RecurringOrderCanceled::class, 'expired' => Option3::class, 'paused' => Option4::class]), Required]
    public RecurringOrderActive|RecurringOrderCanceled|Option3|Option4 $recurringOrderState;
}
