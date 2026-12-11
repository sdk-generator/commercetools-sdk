<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Output formatting applied to every `tools/call` response on the MCP Server. The value names the conversion performed; when the field is absent, the response content shape is left untouched.
 *
 * - `JsonToTabular`: converts JSON tool output into a tabular representation.
 *
 * Used by:
 * - McpServerToolOutputFormatting
 */
enum ToolOutputFormattingEnum: string
{
    case JsonToTabular = 'JsonToTabular';
}
