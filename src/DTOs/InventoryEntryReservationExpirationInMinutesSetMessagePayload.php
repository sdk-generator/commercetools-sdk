<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class InventoryEntryReservationExpirationInMinutesSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Format('int32')]
    public int $newReservationExpirationInMinutes;

    #[Format('int32')]
    public int $oldReservationExpirationInMinutes;
}
