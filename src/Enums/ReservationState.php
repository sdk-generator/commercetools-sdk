<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ReservationState: string
{
    case Committed = 'Committed';
    case Created = 'Created';
    case Expired = 'Expired';
    case Released = 'Released';
    case Updated = 'Updated';
}
