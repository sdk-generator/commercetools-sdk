<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum McpServerDraftAuthenticationMode: string
{
    case ClientCredentials = 'ClientCredentials';
    case CommercetoolsIdentity = 'CommercetoolsIdentity';
}
