<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{Cart, CartDraft, CartPagedQueryResponse, CartUpdate, ErrorResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyCartsByIDResponse200Headers, GetByProjectKeyCartsResponse200Headers,
    PostByProjectKeyCartsByIDResponse200Headers, PostByProjectKeyCartsResponse201Headers
};
use \CommercetoolsSDK\Path\IDProjectKeyPath2cb66971;
use \CommercetoolsSDK\Query\{
    DataErasureExpandVersionQuery5f28cdd2, ExpandQuery5747c32a,
    VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c, WhereQuery1fe1e1f6
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CartsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyCartsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CartPagedQueryResponse {
        /** @var CartPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/carts',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => CartPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        ?WhereQuery1fe1e1f6 $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/carts',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyCartsResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        CartDraft $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Cart {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/carts',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_orders:' . $projectKey,
                    ],
                ],
            ],
            responses: [201 => Cart::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndID(
        IDProjectKeyPath2cb66971 $path,
        DataErasureExpandVersionQuery5f28cdd2 $query,
        ?Connector $connector = null,
    ): Cart {
        /** @var Cart $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/carts/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Cart::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyCartsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPath2cb66971 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Cart {
        /** @var Cart $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/carts/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Cart::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        IDProjectKeyPath2cb66971 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/carts/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyCartsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyPath2cb66971 $path,
        CartUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Cart {
        /** @var Cart $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/carts/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Cart::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
