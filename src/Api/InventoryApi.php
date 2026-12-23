<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    ErrorResponse, InventoryEntry, InventoryEntryDraft, InventoryEntryUpdate, InventoryPagedQueryResponse
};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyInventoryByIDResponse200Headers, GetByProjectKeyInventoryResponse200Headers,
    PostByProjectKeyInventoryByIDResponse200Headers, PostByProjectKeyInventoryResponse201Headers
};
use \CommercetoolsSDK\Path\IDProjectKeyPath00b6f655;
use \CommercetoolsSDK\Query\{
    ExpandQuery5747c32a, ExpandVersionQuery604d1d34, HeadByProjectKeyInventoryQuery,
    VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class InventoryApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInventoryResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): InventoryPagedQueryResponse {
        /** @var InventoryPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/inventory',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => InventoryPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        ?HeadByProjectKeyInventoryQuery $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/inventory',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyInventoryResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        InventoryEntryDraft $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): InventoryEntry {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/inventory',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [201 => InventoryEntry::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndID(
        IDProjectKeyPath00b6f655 $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): InventoryEntry {
        /** @var InventoryEntry $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/inventory/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => InventoryEntry::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInventoryByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPath00b6f655 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): InventoryEntry {
        /** @var InventoryEntry $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/inventory/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => InventoryEntry::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        IDProjectKeyPath00b6f655 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/inventory/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyInventoryByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyPath00b6f655 $path,
        InventoryEntryUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): InventoryEntry {
        /** @var InventoryEntry $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/inventory/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => InventoryEntry::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
