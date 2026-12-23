<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, VariantProjection, VariantProjectionPagedQueryResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyVariantProjectionsByIDResponse200Headers, GetByProjectKeyVariantProjectionsResponse200Headers
};
use \CommercetoolsSDK\Path\IDProjectKeyPath72825d32;
use \CommercetoolsSDK\Query\{
    ExpandFilterAttributesLocaleProjectionPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPri3f67e22d1daa6248,
    FilterAttributesLocaleProjectionPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupStagedQuery,
    FilterAttributesLocaleProjectionPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupStagedWhereQuery,
    VarAZAZ09ExpandFilterAttributesLimitLocaleProjectionOffsetPriceChannelPriceCountryPriceCurrencyP85b0fb9cf265e166
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class VariantProjectionsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyVariantProjectionsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?VarAZAZ09ExpandFilterAttributesLimitLocaleProjectionOffsetPriceChannelPriceCountryPriceCurrencyP85b0fb9cf265e166 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): VariantProjectionPagedQueryResponse {
        /** @var VariantProjectionPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/variant-projections',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $projectKey,
                        'view_published_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => VariantProjectionPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        ?FilterAttributesLocaleProjectionPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupStagedWhereQuery $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/variant-projections',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $projectKey,
                        'view_published_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyVariantProjectionsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPath72825d32 $path,
        ?ExpandFilterAttributesLocaleProjectionPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPri3f67e22d1daa6248 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): VariantProjection {
        /** @var VariantProjection $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/variant-projections/{ID}',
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

    public static function headByProjectKeyAndID(
        IDProjectKeyPath72825d32 $path,
        ?FilterAttributesLocaleProjectionPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupStagedQuery $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/variant-projections/{ID}',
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
