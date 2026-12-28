<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, McpServer, McpServerDraft, McpServerPagedQueryResponse, McpServerUpdate};
use \CommercetoolsSDK\Headers\ByProjectKey\McpServers\ByID\Delete\Response200 as DeleteResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\McpServers\ByID\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\McpServers\Get\Response200;
use \CommercetoolsSDK\Path\ByProjectKey\McpServers\ByID;
use \CommercetoolsSDK\Query\ByProjectKey\McpServers\Get;
use \CommercetoolsSDK\Query\ByProjectKey\McpServers\ByID\Delete;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class McpServersApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?Get $query = null,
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
     * @see DeleteResponse200::fromResponse() HTTP 200
     */
    public static function deleteByProjectKeyAndID(
        ByID $path,
        Delete $query,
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
     * @see GetResponse200::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        ByID $path,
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
        ByID $path,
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
