<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\InStore\KeyStoreKey;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    CartDiscount, CartDiscountDraft, CartDiscountPagedQueryResponse, CartDiscountUpdate, ErrorResponse
};
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\ByID\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\ByID\Post\Response200 as PostResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\Get\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\Post\Response201;
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\CartDiscounts;
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\ByID;
use \CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\{Get, Head, Post};
use \CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\ByID\{
    Delete, Get as ByIDGet, Post as ByIDPost
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CartDiscountsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        CartDiscounts $path,
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CartDiscountPagedQueryResponse {
        /** @var CartDiscountPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/cart-discounts',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $path->projectKey,
                        'view_orders:' . $path->projectKey . ':' . $path->storeKey,
                        'view_cart_discounts:' . $path->projectKey,
                        'view_cart_discounts:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => CartDiscountPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        CartDiscounts $path,
        ?Head $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/cart-discounts',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $path->projectKey,
                        'view_orders:' . $path->projectKey . ':' . $path->storeKey,
                        'view_cart_discounts:' . $path->projectKey,
                        'view_cart_discounts:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response201::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        CartDiscounts $path,
        CartDiscountDraft $body,
        ?Post $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CartDiscount {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/cart-discounts',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_orders:' . $path->projectKey,
                        'manage_orders:' . $path->projectKey . ':' . $path->storeKey,
                        'manage_cart_discounts:' . $path->projectKey,
                        'manage_cart_discounts:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [201 => CartDiscount::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndID(
        ByID $path,
        Delete $query,
        ?Connector $connector = null,
    ): CartDiscount {
        /** @var CartDiscount $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/in-store/key={storeKey}/cart-discounts/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_orders:' . $path->projectKey,
                        'manage_orders:' . $path->projectKey . ':' . $path->storeKey,
                        'manage_cart_discounts:' . $path->projectKey,
                        'manage_cart_discounts:' . $path->projectKey . ':' . $path->storeKey,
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
     * @see GetResponse200::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        ByID $path,
        ?ByIDGet $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CartDiscount {
        /** @var CartDiscount $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/cart-discounts/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $path->projectKey,
                        'view_orders:' . $path->projectKey . ':' . $path->storeKey,
                        'view_cart_discounts:' . $path->projectKey,
                        'view_cart_discounts:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => CartDiscount::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        ByID $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/cart-discounts/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $path->projectKey,
                        'view_orders:' . $path->projectKey . ':' . $path->storeKey,
                        'view_cart_discounts:' . $path->projectKey,
                        'view_cart_discounts:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostResponse200::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        ByID $path,
        CartDiscountUpdate $body,
        ?ByIDPost $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CartDiscount {
        /** @var CartDiscount $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/cart-discounts/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_orders:' . $path->projectKey,
                        'manage_orders:' . $path->projectKey . ':' . $path->storeKey,
                        'manage_cart_discounts:' . $path->projectKey,
                        'manage_cart_discounts:' . $path->projectKey . ':' . $path->storeKey,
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
