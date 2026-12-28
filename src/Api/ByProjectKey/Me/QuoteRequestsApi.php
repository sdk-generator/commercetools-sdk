<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Me;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    ErrorResponse, MyQuoteRequestDraft, MyQuoteRequestUpdate, QuoteRequest, QuoteRequestPagedQueryResponse
};
use \CommercetoolsSDK\Headers\ByProjectKey\Me\QuoteRequests\ByID\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Me\QuoteRequests\ByID\Post\Response200 as PostResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Me\QuoteRequests\Get\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\Me\QuoteRequests\Post\Response201;
use \CommercetoolsSDK\Path\ByProjectKey\Me\QuoteRequests\ByID;
use \CommercetoolsSDK\Query\ByProjectKey\Me\QuoteRequests\{Get, Head, Post};
use \CommercetoolsSDK\Query\ByProjectKey\Me\QuoteRequests\ByID\{Get as ByIDGet, Post as ByIDPost};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class QuoteRequestsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        string $scopeId,
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): QuoteRequestPagedQueryResponse {
        /** @var QuoteRequestPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/me/quote-requests',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_quote_requests:' . $projectKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => QuoteRequestPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        string $scopeId,
        ?Head $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/me/quote-requests',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_quote_requests:' . $projectKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response201::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        MyQuoteRequestDraft $body,
        string $scopeId,
        ?Post $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): QuoteRequest {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/me/quote-requests',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_quote_requests:' . $projectKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [201 => QuoteRequest::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetResponse200::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        ByID $path,
        string $scopeId,
        ?ByIDGet $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): QuoteRequest {
        /** @var QuoteRequest $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/me/quote-requests/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_quote_requests:' . $path->projectKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => QuoteRequest::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        ByID $path,
        string $scopeId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/me/quote-requests/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_quote_requests:' . $path->projectKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostResponse200::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        ByID $path,
        MyQuoteRequestUpdate $body,
        string $scopeId,
        ?ByIDPost $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): QuoteRequest {
        /** @var QuoteRequest $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/me/quote-requests/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_quote_requests:' . $path->projectKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => QuoteRequest::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
