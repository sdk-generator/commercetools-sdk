<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\McpServers;

final class Types extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/mcp-servers/types [operationId: get.by.projectKey.mcp-servers.types] */
    /**
     * Query MCP Server types
     *
     * Returns the catalog of available [MCP Server types](ctp:api:type:McpServerType), each with its major versions and the tools you can enable for them.
     */
    public static function get(string $projectKey): \CommercetoolsSDK\Collections\ByProjectKey\McpServers\Types\Get\McpServersTypesCollection
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\McpServers\Types::class)->get($projectKey);
    }

    /** GET /{projectKey}/mcp-servers/types/{mcpServerType} [operationId: get.by.projectKey.mcp-servers.types.by.mcpServerType] */
    /**
     * Get MCP Server type
     *
     * Returns a single [MCP Server type](ctp:api:type:McpServerType). When `majorVersion` is omitted, the latest major version is returned.
     */
    public static function getByMcpServerType(\CommercetoolsSDK\PathParams\ByProjectKey\McpServers\Types\ByMcpServerType $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\McpServers\Types\ByMcpServerType\Get $query = null): \CommercetoolsSDK\DTOs\McpServer\Type
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\McpServers\Types::class)->getByMcpServerType($identifier, $query);
    }
}
