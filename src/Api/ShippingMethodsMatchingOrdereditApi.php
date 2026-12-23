<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, ShippingMethodPagedQueryResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyShippingMethodsMatchingOrdereditResponse200Headers,
    HeadByProjectKeyShippingMethodsMatchingOrdereditResponse200Headers
};
use \CommercetoolsSDK\Query\CountryOrderEditIdStateQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ShippingMethodsMatchingOrdereditApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyShippingMethodsMatchingOrdereditResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        CountryOrderEditIdStateQuery $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ShippingMethodPagedQueryResponse {
        /** @var ShippingMethodPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/shipping-methods/matching-orderedit',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $projectKey,
                        'view_shipping_methods:' . $projectKey,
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
     * @see HeadByProjectKeyShippingMethodsMatchingOrdereditResponse200Headers::fromResponse() HTTP 200
     */
    public static function headByProjectKey(
        string $projectKey,
        CountryOrderEditIdStateQuery $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/shipping-methods/matching-orderedit',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_orders:' . $projectKey,
                        'view_shipping_methods:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 400 => null, 401 => null, 403 => null, 404 => null, 500 => null, 502 => null, 503 => null],
            onResponse: $onResponse,
            connector: self::connection($connector),
        );
    }
}
