<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, OrderEdit, OrderEditUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyOrdersEditsKeyKeyResponse200Headers, PostByProjectKeyOrdersEditsKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPathb86b5f64;
use \CommercetoolsSDK\Query\{ExpandQuery5747c32a, ExpandVersionQuery604d1d34};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class OrdersEditsKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPathb86b5f64 $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): OrderEdit {
        /** @var OrderEdit $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/orders/edits/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_order_edits:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => OrderEdit::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyOrdersEditsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPathb86b5f64 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): OrderEdit {
        /** @var OrderEdit $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/orders/edits/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_order_edits:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => OrderEdit::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPathb86b5f64 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/orders/edits/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_order_edits:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyOrdersEditsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPathb86b5f64 $path,
        OrderEditUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): OrderEdit {
        /** @var OrderEdit $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/orders/edits/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_order_edits:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => OrderEdit::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
