<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{BusinessUnitSearchIndexingStatusResponse, ErrorResponse};
use \CommercetoolsSDK\Headers\GetByProjectKeyBusinessUnitsSearchIndexingStatusResponse200Headers;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BusinessUnitsSearchIndexingStatusApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyBusinessUnitsSearchIndexingStatusResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): BusinessUnitSearchIndexingStatusResponse {
        /** @var BusinessUnitSearchIndexingStatusResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/business-units/search/indexing-status',
            path: new UriParams(['projectKey' => $projectKey]),
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_project_settings:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => BusinessUnitSearchIndexingStatusResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
