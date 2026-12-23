<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, ShippingMethod, ShippingMethodUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyShippingMethodsKeyKeyResponse200Headers, PostByProjectKeyShippingMethodsKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPath341afa92;
use \CommercetoolsSDK\Query\{ExpandQuery5747c32a, ExpandVersionQuery604d1d34};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ShippingMethodsKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPath341afa92 $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): ShippingMethod {
        /** @var ShippingMethod $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/shipping-methods/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_orders:' . $path->projectKey,
                        'manage_shipping_methods:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ShippingMethod::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyShippingMethodsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPath341afa92 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShippingMethod {
        /** @var ShippingMethod $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/shipping-methods/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $path->projectKey,
                        'view_shipping_methods:' . $path->projectKey,
                        'manage_my_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ShippingMethod::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPath341afa92 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/shipping-methods/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $path->projectKey,
                        'view_shipping_methods:' . $path->projectKey,
                        'manage_my_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyShippingMethodsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPath341afa92 $path,
        ShippingMethodUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShippingMethod {
        /** @var ShippingMethod $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/shipping-methods/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_orders:' . $path->projectKey,
                        'manage_shipping_methods:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ShippingMethod::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
