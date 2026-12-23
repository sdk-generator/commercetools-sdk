<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, VariantProjection};
use \CommercetoolsSDK\Headers\GetByProjectKeyVariantProjectionsKeyKeyResponse200Headers;
use \CommercetoolsSDK\Path\KeyProjectKeyPathca02e423;
use \CommercetoolsSDK\Query\{
    ExpandFilterAttributesLocaleProjectionPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPri3f67e22d1daa6248,
    FilterAttributesLocaleProjectionPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupStagedQuery
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VariantProjectionsKeyKeyApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyVariantProjectionsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPathca02e423 $path,
        ?ExpandFilterAttributesLocaleProjectionPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPri3f67e22d1daa6248 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): VariantProjection {
        /** @var VariantProjection $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/variant-projections/key={key}',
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
            responses: [200 => VariantProjection::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPathca02e423 $path,
        ?FilterAttributesLocaleProjectionPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupStagedQuery $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/variant-projections/key={key}',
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
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }
}
