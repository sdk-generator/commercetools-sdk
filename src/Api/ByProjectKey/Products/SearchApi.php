<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Products;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, ProductPagedSearchResponse, ProductSearchRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SearchApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        string $projectKey,
        ProductSearchRequest $body,
        ?Connector $connector = null,
    ): ProductPagedSearchResponse {
        /** @var ProductPagedSearchResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/products/search',
            path: new UriParams(['projectKey' => $projectKey]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_published_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => ProductPagedSearchResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
