<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\InStore\KeyStoreKey;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, ProductsInStorePagedQueryResponse};
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\ProductSelectionAssignments\Get\Response200;
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\ProductSelectionAssignments;
use \CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\ProductSelectionAssignments\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ProductSelectionAssignmentsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        ProductSelectionAssignments $path,
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ProductsInStorePagedQueryResponse {
        /** @var ProductsInStorePagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/product-selection-assignments',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_product_selections:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ProductsInStorePagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
