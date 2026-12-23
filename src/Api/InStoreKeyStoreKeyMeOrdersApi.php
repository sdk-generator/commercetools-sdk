<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, MyOrderFromCartDraft, Order, OrderPagedQueryResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyInStoreKeyStoreKeyMeOrdersByIDResponse200Headers,
    GetByProjectKeyInStoreKeyStoreKeyMeOrdersResponse200Headers,
    PostByProjectKeyInStoreKeyStoreKeyMeOrdersResponse201Headers
};
use \CommercetoolsSDK\Path\{IDProjectKeyStoreKeyPathc905fba9, ProjectKeyStoreKeyPath};
use \CommercetoolsSDK\Query\{
    ExpandQuery5747c32a, VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c, WhereQuery1fe1e1f6
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InStoreKeyStoreKeyMeOrdersApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInStoreKeyStoreKeyMeOrdersResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        ProjectKeyStoreKeyPath $path,
        string $scopeId,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): OrderPagedQueryResponse {
        /** @var OrderPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/me/orders',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_orders:' . $path->projectKey,
                        'manage_my_orders:' . $path->projectKey . ':' . $path->storeKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => OrderPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        ProjectKeyStoreKeyPath $path,
        string $scopeCustomerId,
        string $scopeAnonymousId,
        ?WhereQuery1fe1e1f6 $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/me/orders',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_orders:' . $path->projectKey,
                        'manage_my_orders:' . $path->projectKey . ':' . $path->storeKey,
                        'customer:' . $scopeCustomerId,
                        'anonymous_id:' . $scopeAnonymousId,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyInStoreKeyStoreKeyMeOrdersResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        ProjectKeyStoreKeyPath $path,
        MyOrderFromCartDraft $body,
        string $scopeId,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Order {
        /** @var Order $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/me/orders',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_orders:' . $path->projectKey,
                        'manage_my_orders:' . $path->projectKey . ':' . $path->storeKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [201 => Order::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInStoreKeyStoreKeyMeOrdersByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyStoreKeyPathc905fba9 $path,
        string $scopeId,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Order {
        /** @var Order $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/me/orders/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_orders:' . $path->projectKey,
                        'manage_my_orders:' . $path->projectKey . ':' . $path->storeKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => Order::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        IDProjectKeyStoreKeyPathc905fba9 $path,
        string $scopeId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/me/orders/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_orders:' . $path->projectKey,
                        'manage_my_orders:' . $path->projectKey . ':' . $path->storeKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }
}
