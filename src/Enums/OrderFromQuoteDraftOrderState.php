<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum OrderFromQuoteDraftOrderState: string
{
    case Cancelled = 'Cancelled';
    case Complete = 'Complete';
    case Confirmed = 'Confirmed';
    case Open = 'Open';
}
