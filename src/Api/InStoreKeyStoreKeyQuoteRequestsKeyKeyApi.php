<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, QuoteRequest, QuoteRequestUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyInStoreKeyStoreKeyQuoteRequestsKeyKeyResponse200Headers,
    PostByProjectKeyInStoreKeyStoreKeyQuoteRequestsKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyStoreKeyPathe44c634b;
use \CommercetoolsSDK\Query\{DataErasureExpandVersionQuery5f28cdd2, ExpandQuery5747c32a};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InStoreKeyStoreKeyQuoteRequestsKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyStoreKeyPathe44c634b $path,
        DataErasureExpandVersionQuery5f28cdd2 $query,
        ?Connector $connector = null,
    ): QuoteRequest {
        /** @var QuoteRequest $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/in-store/key={storeKey}/quote-requests/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_quote_requests:' . $path->projectKey,
                        'manage_quote_requests:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => QuoteRequest::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInStoreKeyStoreKeyQuoteRequestsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyStoreKeyPathe44c634b $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): QuoteRequest {
        /** @var QuoteRequest $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/quote-requests/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_quote_requests:' . $path->projectKey,
                        'view_quote_requests:' . $path->projectKey . ':' . $path->storeKey,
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
        KeyProjectKeyStoreKeyPathe44c634b $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/quote-requests/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_quote_requests:' . $path->projectKey,
                        'view_quote_requests:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyInStoreKeyStoreKeyQuoteRequestsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyStoreKeyPathe44c634b $path,
        QuoteRequestUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): QuoteRequest {
        /** @var QuoteRequest $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/quote-requests/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_quote_requests:' . $path->projectKey,
                        'manage_quote_requests:' . $path->projectKey . ':' . $path->storeKey,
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
