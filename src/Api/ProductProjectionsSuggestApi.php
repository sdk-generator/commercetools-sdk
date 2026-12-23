<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\Collections\SuggestionResult;
use \CommercetoolsSDK\DTOs\ErrorResponse;
use \CommercetoolsSDK\Headers\GetByProjectKeyProductProjectionsSuggestResponse200Headers;
use \CommercetoolsSDK\Query\GetByProjectKeyProductProjectionsSuggestQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ProductProjectionsSuggestApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyProductProjectionsSuggestResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?GetByProjectKeyProductProjectionsSuggestQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): SuggestionResult {
        /** @var SuggestionResult $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/product-projections/suggest',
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
            responses: [200 => SuggestionResult::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
