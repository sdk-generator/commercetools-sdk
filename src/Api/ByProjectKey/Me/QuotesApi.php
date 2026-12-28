<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Me;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, MyQuoteUpdate, Quote, QuotePagedQueryResponse};
use \CommercetoolsSDK\Headers\ByProjectKey\Me\Quotes\ByID\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Me\Quotes\ByID\Post\Response200 as PostResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Me\Quotes\Get\Response200;
use \CommercetoolsSDK\Path\ByProjectKey\Me\Quotes\ByID;
use \CommercetoolsSDK\Query\ByProjectKey\Me\Quotes\{Get, Head};
use \CommercetoolsSDK\Query\ByProjectKey\Me\Quotes\ByID\{Get as ByIDGet, Post};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class QuotesApi extends CommercetoolsSDK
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
    ): QuotePagedQueryResponse {
        /** @var QuotePagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/me/quotes',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_quotes:' . $projectKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => QuotePagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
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
            uri: '/{projectKey}/me/quotes',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_quotes:' . $projectKey,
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
     * @see GetResponse200::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        ByID $path,
        string $scopeId,
        ?ByIDGet $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Quote {
        /** @var Quote $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/me/quotes/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_quotes:' . $path->projectKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => Quote::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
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
            uri: '/{projectKey}/me/quotes/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_quotes:' . $path->projectKey,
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
        MyQuoteUpdate $body,
        string $scopeId,
        ?Post $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Quote {
        /** @var Quote $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/me/quotes/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_quotes:' . $path->projectKey,
                        'customer_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => Quote::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
