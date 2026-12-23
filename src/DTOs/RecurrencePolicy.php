<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\{Discriminator, Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class RecurrencePolicy extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    public CreatedBy $createdBy;

    public LocalizedString $description;

    #[Required]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Format('int32'), Range(min: 1)]
    public int $minDaysBetweenOrders;

    public LocalizedString $name;

    #[Discriminator('type', ['dayOfMonth' => DayOfMonthSchedule::class, 'standard' => StandardSchedule::class]), Required]
    public DayOfMonthSchedule|StandardSchedule $schedule;
}
