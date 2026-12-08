<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\McpServers;

final class Types extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/mcp-servers/types',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_project:{projectKey}',
                    'manage_mcp_servers:{projectKey}',
                    'view_mcp_servers:{projectKey}',
                ],
            ],
        ],
        'errors' => [
            400 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            401 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            403 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            404 => null,
            500 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            502 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            503 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            404 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            502 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            503 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\Collections\\ByProjectKey\\McpServers\\Types\\Get\\McpServersTypesCollection',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Query MCP Server types
     *
     * Returns the catalog of available [MCP Server types](ctp:api:type:McpServerType), each with its major versions and the tools you can enable for them.
     */
    public function get(string $projectKey): \CommercetoolsSDK\Collections\ByProjectKey\McpServers\Types\Get\McpServersTypesCollection
    {
        /** @var \CommercetoolsSDK\Collections\ByProjectKey\McpServers\Types\Get\McpServersTypesCollection $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['projectKey' => $projectKey]);
        return $result;
    }

    private const array GET_BY_MCP_SERVER_TYPE = [
        'method' => 'GET',
        'path' => '/{projectKey}/mcp-servers/types/{mcpServerType}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_project:{projectKey}',
                    'manage_mcp_servers:{projectKey}',
                    'view_mcp_servers:{projectKey}',
                ],
            ],
        ],
        'errors' => [
            400 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            401 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            403 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            404 => null,
            500 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            502 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            503 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            404 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            502 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            503 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\McpServer\\Type',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get MCP Server type
     *
     * Returns a single [MCP Server type](ctp:api:type:McpServerType). When `majorVersion` is omitted, the latest major version is returned.
     */
    public function getByMcpServerType(\CommercetoolsSDK\PathParams\ByProjectKey\McpServers\Types\ByMcpServerType $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\McpServers\Types\ByMcpServerType\Get $query = null): \CommercetoolsSDK\DTOs\McpServer\Type
    {
        /** @var \CommercetoolsSDK\DTOs\McpServer\Type $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_MCP_SERVER_TYPE), path: $identifier, query: $query);
        return $result;
    }
}
