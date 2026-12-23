<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CustomerDraftAuthenticationMode: string
{
    case ExternalAuth = 'ExternalAuth';
    case Password = 'Password';
}
