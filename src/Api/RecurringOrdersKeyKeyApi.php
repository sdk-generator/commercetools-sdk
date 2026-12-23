<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, RecurringOrder, RecurringOrderUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyRecurringOrdersKeyKeyResponse200Headers, PostByProjectKeyRecurringOrdersKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPath9c895b07;
use \CommercetoolsSDK\Query\{DataErasureExpandVersionQuery5f28cdd2, ExpandQuery5747c32a};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RecurringOrdersKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPath9c895b07 $path,
        DataErasureExpandVersionQuery5f28cdd2 $query,
        ?Connector $connector = null,
    ): RecurringOrder {
        /** @var RecurringOrder $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/recurring-orders/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_recurring_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => RecurringOrder::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyRecurringOrdersKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPath9c895b07 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): RecurringOrder {
        /** @var RecurringOrder $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/recurring-orders/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_recurring_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => RecurringOrder::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPath9c895b07 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/recurring-orders/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_recurring_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyRecurringOrdersKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPath9c895b07 $path,
        RecurringOrderUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): RecurringOrder {
        /** @var RecurringOrder $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/recurring-orders/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_recurring_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => RecurringOrder::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
