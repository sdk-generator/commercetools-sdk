<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, McpServer, McpServerUpdate};
use \CommercetoolsSDK\Headers\{
    DeleteByProjectKeyMcpServersKeyKeyResponse200Headers, GetByProjectKeyMcpServersKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPath7f26b43b;
use \CommercetoolsSDK\Query\VersionQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class McpServersKeyKeyApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see DeleteByProjectKeyMcpServersKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function deleteByProjectKey(
        KeyProjectKeyPath7f26b43b $path,
        VersionQuery $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): McpServer {
        /** @var McpServer $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/mcp-servers/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_mcp_servers:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => McpServer::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 409 => ErrorResponse::class, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyMcpServersKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPath7f26b43b $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): McpServer {
        /** @var McpServer $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/mcp-servers/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_mcp_servers:' . $path->projectKey,
                        'view_mcp_servers:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => McpServer::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByProjectKey(
        KeyProjectKeyPath7f26b43b $path,
        McpServerUpdate $body,
        ?Connector $connector = null,
    ): McpServer {
        /** @var McpServer $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/mcp-servers/key={key}',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_mcp_servers:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => McpServer::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 409 => ErrorResponse::class, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
