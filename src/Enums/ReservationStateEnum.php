<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Status of the [Reservation](ctp:api:type:Reservation).
 *
 * Used by:
 * - ReservationState
 */
enum ReservationStateEnum: string
{
    case Committed = 'Committed';
    case Created = 'Created';
    case Expired = 'Expired';
    case Released = 'Released';
    case Updated = 'Updated';
}
