<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum McpServerTypeToolOperationType: string
{
    case Read = 'read';
    case Write = 'write';
}
