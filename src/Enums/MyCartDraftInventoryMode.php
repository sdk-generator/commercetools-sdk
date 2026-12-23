<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum MyCartDraftInventoryMode: string
{
    case None = 'None';
    case ReserveOnCart = 'ReserveOnCart';
    case ReserveOnOrder = 'ReserveOnOrder';
    case TrackOnly = 'TrackOnly';
}
