<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, VariantAttributes};
use \CommercetoolsSDK\Headers\GetByProjectKeyProductProjectionsByIDVariantAttributesResponse200Headers;
use \CommercetoolsSDK\Path\IDProjectKeyPath80288288;
use \CommercetoolsSDK\Query\FilterAttributesFilterSupplyChannelsLocaleProjectionStagedQuery8e4fc58e;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ProductProjectionsVariantAttributesApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyProductProjectionsByIDVariantAttributesResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPath80288288 $path,
        FilterAttributesFilterSupplyChannelsLocaleProjectionStagedQuery8e4fc58e $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): VariantAttributes {
        /** @var VariantAttributes $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/product-projections/{ID}/variant-attributes',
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
            responses: [200 => VariantAttributes::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
