<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, ShippingMethodPagedQueryResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyShippingMethodsMatchingCartResponse200Headers,
    HeadByProjectKeyShippingMethodsMatchingCartResponse200Headers
};
use \CommercetoolsSDK\Query\{CartIdExpandQuery, CartIdQuery};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ShippingMethodsMatchingCartApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyShippingMethodsMatchingCartResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        CartIdExpandQuery $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShippingMethodPagedQueryResponse {
        /** @var ShippingMethodPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/shipping-methods/matching-cart',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $projectKey,
                        'view_shipping_methods:' . $projectKey,
                        'manage_my_orders:' . $projectKey,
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
     * @see HeadByProjectKeyShippingMethodsMatchingCartResponse200Headers::fromResponse() HTTP 200
     */
    public static function headByProjectKey(
        string $projectKey,
        CartIdQuery $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/shipping-methods/matching-cart',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $projectKey,
                        'view_shipping_methods:' . $projectKey,
                        'manage_my_orders:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 400 => null, 401 => null, 403 => null, 404 => null, 500 => null, 502 => null, 503 => null],
            onResponse: $onResponse,
            connector: self::connection($connector),
        );
    }
}
