<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ApiClient, ApiClientDraft, ApiClientPagedQueryResponse, ErrorResponse};
use \CommercetoolsSDK\Headers\{
    DeleteByProjectKeyApiClientsByIDResponse200Headers, GetByProjectKeyApiClientsByIDResponse200Headers,
    GetByProjectKeyApiClientsResponse200Headers, HeadByProjectKeyApiClientsByIDResponse200Headers,
    PostByProjectKeyApiClientsResponse201Headers
};
use \CommercetoolsSDK\Path\IDProjectKeyPathccb6fc98;
use \CommercetoolsSDK\Query\{
    ExpandQuery5747c32a, HeadByProjectKeyApiClientsQuery, VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ApiClientsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyApiClientsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ApiClientPagedQueryResponse {
        /** @var ApiClientPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/api-clients',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_api_clients:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => ApiClientPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        ?HeadByProjectKeyApiClientsQuery $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/api-clients',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_api_clients:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyApiClientsResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        ApiClientDraft $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ApiClient {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/api-clients',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_api_clients:' . $projectKey,
                    ],
                ],
            ],
            responses: [201 => ApiClient::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see DeleteByProjectKeyApiClientsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function deleteByProjectKeyAndID(
        IDProjectKeyPathccb6fc98 $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ApiClient {
        /** @var ApiClient $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/api-clients/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_api_clients:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ApiClient::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyApiClientsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPathccb6fc98 $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ApiClient {
        /** @var ApiClient $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/api-clients/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_api_clients:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ApiClient::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see HeadByProjectKeyApiClientsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function headByProjectKeyAndID(
        IDProjectKeyPathccb6fc98 $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/api-clients/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_api_clients:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 400 => null, 401 => null, 403 => null, 404 => null, 500 => null, 502 => null, 503 => null],
            onResponse: $onResponse,
            connector: self::connection($connector),
        );
    }
}
