<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\AuthenticationMode;

/**
 * Determines how AI agents authenticate when connecting to the MCP Server.
 *
 * Used by:
 * - McpServerAuthenticationMode
 * - McpServerDraft.AuthenticationMode
 */
enum McpServerEnum: string
{
    case ClientCredentials = 'ClientCredentials';
    case CommercetoolsIdentity = 'CommercetoolsIdentity';
}
