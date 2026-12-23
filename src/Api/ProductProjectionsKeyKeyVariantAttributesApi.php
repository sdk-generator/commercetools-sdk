<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, VariantAttributes};
use \CommercetoolsSDK\Headers\GetByProjectKeyProductProjectionsKeyKeyVariantAttributesResponse200Headers;
use \CommercetoolsSDK\Path\KeyProjectKeyPatha0fad03d;
use \CommercetoolsSDK\Query\FilterAttributesFilterSupplyChannelsLocaleProjectionStagedQuery8e4fc58e;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ProductProjectionsKeyKeyVariantAttributesApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyProductProjectionsKeyKeyVariantAttributesResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPatha0fad03d $path,
        FilterAttributesFilterSupplyChannelsLocaleProjectionStagedQuery8e4fc58e $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): VariantAttributes {
        /** @var VariantAttributes $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/product-projections/key={key}/variant-attributes',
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
