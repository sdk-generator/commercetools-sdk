<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Me\QuoteRequests;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, MyQuoteRequestUpdate, QuoteRequest};
use \CommercetoolsSDK\Headers\ByProjectKey\Me\QuoteRequests\KeyKey\Get\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\Me\QuoteRequests\KeyKey\Post\Response200 as PostResponse200;
use \CommercetoolsSDK\Path\ByProjectKey\Me\QuoteRequests\KeyKey;
use \CommercetoolsSDK\Query\ByProjectKey\Me\QuoteRequests\KeyKey\{Get, Post};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class KeyKeyApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyKey $path,
        string $scopeId,
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): QuoteRequest {
        /** @var QuoteRequest $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/me/quote-requests/key={key}',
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

    public static function headByProjectKey(
        KeyKey $path,
        string $scopeId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/me/quote-requests/key={key}',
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
    public static function postByProjectKey(
        KeyKey $path,
        MyQuoteRequestUpdate $body,
        string $scopeId,
        ?Post $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): QuoteRequest {
        /** @var QuoteRequest $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/me/quote-requests/key={key}',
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
