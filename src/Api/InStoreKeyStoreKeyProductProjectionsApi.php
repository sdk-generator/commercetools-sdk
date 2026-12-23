<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, ProductProjection};
use \CommercetoolsSDK\Headers\GetByProjectKeyInStoreKeyStoreKeyProductProjectionsByIDResponse200Headers;
use \CommercetoolsSDK\Path\IDProjectKeyStoreKeyPath98f374f6;
use \CommercetoolsSDK\Query\ExpandFilterAttributesLocaleProjectionPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPri7611f74011b82b7d;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InStoreKeyStoreKeyProductProjectionsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInStoreKeyStoreKeyProductProjectionsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyStoreKeyPath98f374f6 $path,
        ?ExpandFilterAttributesLocaleProjectionPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPri7611f74011b82b7d $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ProductProjection {
        /** @var ProductProjection $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/product-projections/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                        'view_published_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ProductProjection::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        IDProjectKeyStoreKeyPath98f374f6 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/product-projections/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                        'view_published_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }
}
