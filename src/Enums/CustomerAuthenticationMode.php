<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CustomerAuthenticationMode: string
{
    case ExternalAuth = 'ExternalAuth';
    case Password = 'Password';
}
