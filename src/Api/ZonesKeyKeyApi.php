<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, Zone, ZoneUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyZonesKeyKeyResponse200Headers, PostByProjectKeyZonesKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPathac143d45;
use \CommercetoolsSDK\Query\{ExpandQuery5747c32a, ExpandVersionQuery604d1d34};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ZonesKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPathac143d45 $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): Zone {
        /** @var Zone $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/zones/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_zones:' . $path->projectKey,
                        'manage_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Zone::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyZonesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPathac143d45 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Zone {
        /** @var Zone $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/zones/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_zones:' . $path->projectKey,
                        'view_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Zone::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPathac143d45 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/zones/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_zones:' . $path->projectKey,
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
     * @see PostByProjectKeyZonesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPathac143d45 $path,
        ZoneUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Zone {
        /** @var Zone $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/zones/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_zones:' . $path->projectKey,
                        'manage_orders:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Zone::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
