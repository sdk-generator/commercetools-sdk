<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, ProductsInStorePagedQueryResponse};
use \CommercetoolsSDK\Headers\GetByProjectKeyInStoreKeyStoreKeyProductSelectionAssignmentsResponse200Headers;
use \CommercetoolsSDK\Path\ProjectKeyStoreKeyPath;
use \CommercetoolsSDK\Query\GetByProjectKeyInStoreKeyStoreKeyProductSelectionAssignmentsQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InStoreKeyStoreKeyProductSelectionAssignmentsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInStoreKeyStoreKeyProductSelectionAssignmentsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        ProjectKeyStoreKeyPath $path,
        ?GetByProjectKeyInStoreKeyStoreKeyProductSelectionAssignmentsQuery $query = null,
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
