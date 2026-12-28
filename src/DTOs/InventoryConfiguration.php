<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class InventoryConfiguration extends DTO
{
    #[Required]
    public bool $releaseExpiredReservations;

    #[Format('int32'), Range(min: 1, max: 44640)]
    public int $reservationExpirationInMinutes;
}
