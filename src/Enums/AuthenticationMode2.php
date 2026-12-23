<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum AuthenticationMode2: string
{
    case ClientCredentials = 'ClientCredentials';
    case CommercetoolsIdentity = 'CommercetoolsIdentity';
}
