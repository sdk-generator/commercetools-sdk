<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, StandalonePrice, StandalonePriceUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyStandalonePricesKeyKeyResponse200Headers, PostByProjectKeyStandalonePricesKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPathacca968f;
use \CommercetoolsSDK\Query\{ExpandQuery5747c32a, ExpandVersionQuery604d1d34};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class StandalonePricesKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPathacca968f $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): StandalonePrice {
        /** @var StandalonePrice $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/standalone-prices/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_standalone_prices:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => StandalonePrice::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyStandalonePricesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPathacca968f $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): StandalonePrice {
        /** @var StandalonePrice $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/standalone-prices/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_standalone_prices:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => StandalonePrice::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPathacca968f $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/standalone-prices/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_standalone_prices:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyStandalonePricesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPathacca968f $path,
        StandalonePriceUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): StandalonePrice {
        /** @var StandalonePrice $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/standalone-prices/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_standalone_prices:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => StandalonePrice::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
