<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class RecurringOrderScheduleSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Discriminator('type', ['dayOfMonth' => DayOfMonthSchedule::class, 'standard' => StandardSchedule::class]), Required]
    public DayOfMonthSchedule|StandardSchedule $oldRecurrencePolicySchedule;

    #[Discriminator('type', ['dayOfMonth' => DayOfMonthSchedule::class, 'standard' => StandardSchedule::class]), Required]
    public DayOfMonthSchedule|StandardSchedule $recurrencePolicySchedule;
}
