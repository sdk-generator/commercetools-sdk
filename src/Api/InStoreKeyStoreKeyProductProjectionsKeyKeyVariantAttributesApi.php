<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, VariantAttributes};
use \CommercetoolsSDK\Headers\GetByProjectKeyInStoreKeyStoreKeyProductProjectionsKeyKeyVariantAttributesResponse200Headers;
use \CommercetoolsSDK\Path\KeyProjectKeyStoreKeyPathfe9c9400;
use \CommercetoolsSDK\Query\FilterAttributesFilterSupplyChannelsLocaleProjectionStagedQuery89871ea2;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InStoreKeyStoreKeyProductProjectionsKeyKeyVariantAttributesApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInStoreKeyStoreKeyProductProjectionsKeyKeyVariantAttributesResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyStoreKeyPathfe9c9400 $path,
        FilterAttributesFilterSupplyChannelsLocaleProjectionStagedQuery89871ea2 $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): VariantAttributes {
        /** @var VariantAttributes $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/product-projections/key={key}/variant-attributes',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                        'view_published_products:' . $path->projectKey,
                        'view_products:' . $path->projectKey . ':' . $path->storeKey,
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
