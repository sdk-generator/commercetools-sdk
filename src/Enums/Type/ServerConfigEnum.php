<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Type;

/**
 * MCP Server type. Determines the shape of the configuration and the set of tools available for this MCP Server.
 *
 * Used by:
 * - McpServerConfig.Type
 * - McpServerConfigDraft.Type
 */
enum ServerConfigEnum: string
{
    case CommerceMCP = 'CommerceMCP';
}
