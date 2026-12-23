<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{CustomerSearchIndexingStatusResponse, ErrorResponse};
use \CommercetoolsSDK\Headers\GetByProjectKeyCustomersSearchIndexingStatusResponse200Headers;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CustomersSearchIndexingStatusApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyCustomersSearchIndexingStatusResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CustomerSearchIndexingStatusResponse {
        /** @var CustomerSearchIndexingStatusResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/customers/search/indexing-status',
            path: new UriParams(['projectKey' => $projectKey]),
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_project_settings:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => CustomerSearchIndexingStatusResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
