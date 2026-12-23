<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, ProductProjectionPagedSearchResponse};
use \CommercetoolsSDK\Headers\GetByProjectKeyProductProjectionsSearchResponse200Headers;
use \CommercetoolsSDK\Query\GetByProjectKeyProductProjectionsSearchQuery;
use \GuzzleHttp\Psr7\Utils;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ProductProjectionsSearchApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyProductProjectionsSearchResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?GetByProjectKeyProductProjectionsSearchQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ProductProjectionPagedSearchResponse {
        /** @var ProductProjectionPagedSearchResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/product-projections/search',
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
            responses: [200 => ProductProjectionPagedSearchResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByProjectKey(
        string $projectKey,
        string $body,
        ?Connector $connector = null,
    ): ProductProjectionPagedSearchResponse {
        /** @var ProductProjectionPagedSearchResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/product-projections/search',
            path: new UriParams(['projectKey' => $projectKey]),
            body: Utils::streamFor($body),
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $projectKey,
                        'view_published_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => ProductProjectionPagedSearchResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
