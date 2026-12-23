<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{CustomerPagedSearchResponse, CustomerSearchRequest, ErrorResponse};
use \CommercetoolsSDK\Headers\HeadByProjectKeyCustomersSearchResponse200Headers;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CustomersSearchApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see HeadByProjectKeyCustomersSearchResponse200Headers::fromResponse() HTTP 200
     */
    public static function headByProjectKey(
        string $projectKey,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/customers/search',
            path: new UriParams(['projectKey' => $projectKey]),
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_customers:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 400 => null, 401 => null, 403 => null, 404 => null, 409 => null, 500 => null, 502 => null, 503 => null],
            onResponse: $onResponse,
            connector: self::connection($connector),
        );
    }

    public static function postByProjectKey(
        string $projectKey,
        CustomerSearchRequest $body,
        ?Connector $connector = null,
    ): CustomerPagedSearchResponse {
        /** @var CustomerPagedSearchResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/customers/search',
            path: new UriParams(['projectKey' => $projectKey]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_customers:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => CustomerPagedSearchResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
