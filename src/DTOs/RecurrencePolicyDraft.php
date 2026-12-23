<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class RecurrencePolicyDraft extends DTO
{
    public LocalizedString $description;

    #[Required]
    public string $key;

    #[Format('int32'), Range(min: 1)]
    public int $minDaysBetweenOrders;

    public LocalizedString $name;

    #[Discriminator('type', ['dayOfMonth' => DayOfMonthScheduleDraft::class, 'standard' => StandardScheduleDraft::class]), Required]
    public DayOfMonthScheduleDraft|StandardScheduleDraft $schedule;
}
