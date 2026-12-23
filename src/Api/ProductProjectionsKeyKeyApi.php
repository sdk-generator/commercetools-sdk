<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, ProductProjection};
use \CommercetoolsSDK\Headers\GetByProjectKeyProductProjectionsKeyKeyResponse200Headers;
use \CommercetoolsSDK\Path\KeyProjectKeyPatha0fad03d;
use \CommercetoolsSDK\Query\ExpandFilterAttributesLocaleProjectionPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPri2f93dff650ef33d0;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ProductProjectionsKeyKeyApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyProductProjectionsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPatha0fad03d $path,
        ?ExpandFilterAttributesLocaleProjectionPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPri2f93dff650ef33d0 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ProductProjection {
        /** @var ProductProjection $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/product-projections/key={key}',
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

    public static function headByProjectKey(
        KeyProjectKeyPatha0fad03d $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/product-projections/key={key}',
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
