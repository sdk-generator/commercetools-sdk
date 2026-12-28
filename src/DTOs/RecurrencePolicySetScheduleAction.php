<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class RecurrencePolicySetScheduleAction extends DTO
{
    #[Required]
    public string $action;

    #[Discriminator('type', ['dayOfMonth' => DayOfMonthScheduleDraft::class, 'standard' => StandardScheduleDraft::class]), Required]
    public DayOfMonthScheduleDraft|StandardScheduleDraft $schedule;
}
