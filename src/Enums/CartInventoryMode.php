<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CartInventoryMode: string
{
    case None = 'None';
    case ReserveOnCart = 'ReserveOnCart';
    case ReserveOnOrder = 'ReserveOnOrder';
    case TrackOnly = 'TrackOnly';
}
