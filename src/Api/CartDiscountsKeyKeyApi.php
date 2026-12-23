<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{CartDiscount, CartDiscountUpdate, ErrorResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyCartDiscountsKeyKeyResponse200Headers, PostByProjectKeyCartDiscountsKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPatha0812137;
use \CommercetoolsSDK\Query\{ExpandQuery5747c32a, ExpandVersionQuery604d1d34};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CartDiscountsKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPatha0812137 $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): CartDiscount {
        /** @var CartDiscount $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/cart-discounts/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_orders:' . $path->projectKey,
                        'manage_cart_discounts:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => CartDiscount::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyCartDiscountsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPatha0812137 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CartDiscount {
        /** @var CartDiscount $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/cart-discounts/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $path->projectKey,
                        'view_cart_discounts:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => CartDiscount::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPatha0812137 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/cart-discounts/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $path->projectKey,
                        'view_cart_discounts:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyCartDiscountsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPatha0812137 $path,
        CartDiscountUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CartDiscount {
        /** @var CartDiscount $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/cart-discounts/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_orders:' . $path->projectKey,
                        'manage_cart_discounts:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => CartDiscount::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
