<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum OperationType: string
{
    case Read = 'read';
    case Write = 'write';
}
