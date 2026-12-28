<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum McpServerAuthenticationMode: string
{
    case ClientCredentials = 'ClientCredentials';
    case CommercetoolsIdentity = 'CommercetoolsIdentity';
}
