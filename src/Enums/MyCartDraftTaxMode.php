<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum MyCartDraftTaxMode: string
{
    case Disabled = 'Disabled';
    case External = 'External';
    case ExternalAmount = 'ExternalAmount';
    case Platform = 'Platform';
}
