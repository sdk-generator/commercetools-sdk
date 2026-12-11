<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Whether the tool reads (`read`) or modifies (`write`) data.
 *
 * Used by:
 * - McpServerTypeTool.OperationType
 */
enum OperationTypeEnum: string
{
    case Read = 'read';
    case Write = 'write';
}
