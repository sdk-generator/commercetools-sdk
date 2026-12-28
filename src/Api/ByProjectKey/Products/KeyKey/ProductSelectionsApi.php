<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Products\KeyKey;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{AssignedProductSelectionPagedQueryResponse, ErrorResponse};
use \CommercetoolsSDK\Headers\ByProjectKey\Products\KeyKey\ProductSelections\Get\Response200;
use \CommercetoolsSDK\Path\ByProjectKey\Products\KeyKey\ProductSelections;
use \CommercetoolsSDK\Query\ByProjectKey\Products\KeyKey\ProductSelections\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ProductSelectionsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        ProductSelections $path,
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): AssignedProductSelectionPagedQueryResponse {
        /** @var AssignedProductSelectionPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/products/key={key}/product-selections',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_product_selections:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => AssignedProductSelectionPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
