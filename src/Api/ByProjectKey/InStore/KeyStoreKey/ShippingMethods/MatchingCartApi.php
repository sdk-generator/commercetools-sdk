<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\InStore\KeyStoreKey\ShippingMethods;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, ShippingMethodPagedQueryResponse};
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\ShippingMethods\MatchingCart\Get\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\ShippingMethods\MatchingCart\Head\Response200 as HeadResponse200;
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\ShippingMethods\MatchingCart;
use \CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\ShippingMethods\MatchingCart\{Get, Head};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MatchingCartApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        MatchingCart $path,
        Get $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShippingMethodPagedQueryResponse {
        /** @var ShippingMethodPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/shipping-methods/matching-cart',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $path->projectKey,
                        'view_orders:' . $path->projectKey . ':' . $path->storeKey,
                        'manage_customers:' . $path->projectKey . ':' . $path->storeKey,
                        'view_shipping_methods:' . $path->projectKey,
                        'manage_my_orders:' . $path->projectKey,
                        'manage_my_orders:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => ShippingMethodPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see HeadResponse200::fromResponse() HTTP 200
     */
    public static function headByProjectKey(
        MatchingCart $path,
        Head $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/shipping-methods/matching-cart',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $path->projectKey,
                        'view_orders:' . $path->projectKey . ':' . $path->storeKey,
                        'manage_customers:' . $path->projectKey . ':' . $path->storeKey,
                        'view_shipping_methods:' . $path->projectKey,
                        'manage_my_orders:' . $path->projectKey,
                        'manage_my_orders:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => null, 400 => null, 401 => null, 403 => null, 404 => null, 500 => null, 502 => null, 503 => null],
            onResponse: $onResponse,
            connector: self::connection($connector),
        );
    }
}
