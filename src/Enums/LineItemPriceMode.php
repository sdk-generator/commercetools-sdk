<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum LineItemPriceMode: string
{
    case ExternalPrice = 'ExternalPrice';
    case ExternalTotal = 'ExternalTotal';
    case Platform = 'Platform';
}
