<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\McpServers;

final class KeyKey extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** DELETE /{projectKey}/mcp-servers/key={key} [operationId: delete.by.projectKey.mcp-servers.key={key}] */
    /**
     * Delete MCP Server by Key
     */
    public static function delete(\CommercetoolsSDK\PathParams\ByProjectKey\McpServers\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\McpServers\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\McpServer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\McpServers\KeyKey::class)->delete($identifier, $query);
    }

    /** GET /{projectKey}/mcp-servers/key={key} [operationId: get.by.projectKey.mcp-servers.key={key}] */
    /**
     * Get MCP Server by Key
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\McpServers\KeyKey $identifier): \CommercetoolsSDK\DTOs\McpServer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\McpServers\KeyKey::class)->get($identifier);
    }

    /** POST /{projectKey}/mcp-servers/key={key} [operationId: post.by.projectKey.mcp-servers.key={key}] */
    /**
     * Update MCP Server by Key
     *
     * Specific Error Codes:
     * - [InvalidOperation](ctp:api:type:InvalidOperationError)
     */
    public static function post(\CommercetoolsSDK\PathParams\ByProjectKey\McpServers\KeyKey $identifier, \CommercetoolsSDK\DTOs\McpServer\Update $body): \CommercetoolsSDK\DTOs\McpServer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\McpServers\KeyKey::class)->post($identifier, $body);
    }
}
