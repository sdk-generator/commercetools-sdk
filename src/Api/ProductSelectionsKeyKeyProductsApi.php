<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, ProductSelectionProductPagedQueryResponse};
use \CommercetoolsSDK\Headers\GetByProjectKeyProductSelectionsKeyKeyProductsResponse200Headers;
use \CommercetoolsSDK\Path\KeyProjectKeyPath8c0d8ad8;
use \CommercetoolsSDK\Query\ExpandLimitOffsetSortWhereWithTotalQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ProductSelectionsKeyKeyProductsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyProductSelectionsKeyKeyProductsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPath8c0d8ad8 $path,
        ?ExpandLimitOffsetSortWhereWithTotalQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ProductSelectionProductPagedQueryResponse {
        /** @var ProductSelectionProductPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/product-selections/key={key}/products',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_product_selections:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ProductSelectionProductPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
