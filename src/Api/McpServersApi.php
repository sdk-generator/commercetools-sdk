<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, McpServer, McpServerDraft, McpServerPagedQueryResponse, McpServerUpdate};
use \CommercetoolsSDK\Headers\{
    DeleteByProjectKeyMcpServersByIDResponse200Headers, GetByProjectKeyMcpServersByIDResponse200Headers,
    GetByProjectKeyMcpServersResponse200Headers
};
use \CommercetoolsSDK\Path\IDProjectKeyPathaa7b7999;
use \CommercetoolsSDK\Query\{GetByProjectKeyMcpServersQuery, VersionQuery};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class McpServersApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyMcpServersResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?GetByProjectKeyMcpServersQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): McpServerPagedQueryResponse {
        /** @var McpServerPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/mcp-servers',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_mcp_servers:' . $projectKey,
                        'view_mcp_servers:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => McpServerPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByProjectKey(
        string $projectKey,
        McpServerDraft $body,
        ?Connector $connector = null,
    ): McpServer {
        /** @var McpServer $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/mcp-servers',
            path: new UriParams(['projectKey' => $projectKey]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_mcp_servers:' . $projectKey,
                    ],
                ],
            ],
            responses: [201 => McpServer::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see DeleteByProjectKeyMcpServersByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function deleteByProjectKeyAndID(
        IDProjectKeyPathaa7b7999 $path,
        VersionQuery $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): McpServer {
        /** @var McpServer $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/mcp-servers/{ID}',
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
     * @see GetByProjectKeyMcpServersByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPathaa7b7999 $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): McpServer {
        /** @var McpServer $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/mcp-servers/{ID}',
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

    public static function postByProjectKeyAndID(
        IDProjectKeyPathaa7b7999 $path,
        McpServerUpdate $body,
        ?Connector $connector = null,
    ): McpServer {
        /** @var McpServer $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/mcp-servers/{ID}',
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
