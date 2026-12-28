<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\McpServers;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\Collections\McpServerTypeArray;
use \CommercetoolsSDK\DTOs\{ErrorResponse, McpServerType};
use \CommercetoolsSDK\Headers\ByProjectKey\McpServers\Types\ByMcpServerType\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\McpServers\Types\Get\Response200;
use \CommercetoolsSDK\Path\ByProjectKey\McpServers\Types\ByMcpServerType;
use \CommercetoolsSDK\Query\ByProjectKey\McpServers\Types\ByMcpServerType\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TypesApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): McpServerTypeArray {
        /** @var McpServerTypeArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/mcp-servers/types',
            path: new UriParams(['projectKey' => $projectKey]),
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_project:' . $projectKey,
                        'manage_mcp_servers:' . $projectKey,
                        'view_mcp_servers:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => McpServerTypeArray::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetResponse200::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndMcpServerType(
        ByMcpServerType $path,
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): McpServerType {
        /** @var McpServerType $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/mcp-servers/types/{mcpServerType}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_project:' . $path->projectKey,
                        'manage_mcp_servers:' . $path->projectKey,
                        'view_mcp_servers:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => McpServerType::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
