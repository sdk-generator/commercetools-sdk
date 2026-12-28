<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\InStore\KeyStoreKey;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    ErrorResponse, StagedQuote, StagedQuoteDraft, StagedQuotePagedQueryResponse, StagedQuoteUpdate
};
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID\Post\Response200 as PostResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\Get\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\Post\Response201;
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\StagedQuotes;
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID;
use \CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\{Get, Head, Post};
use \CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\ByID\{
    Delete, Get as ByIDGet, Post as ByIDPost
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class StagedQuotesApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        StagedQuotes $path,
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): StagedQuotePagedQueryResponse {
        /** @var StagedQuotePagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/staged-quotes',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_staged_quotes:' . $path->projectKey,
                        'view_staged_quotes:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => StagedQuotePagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        StagedQuotes $path,
        ?Head $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/staged-quotes',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_staged_quotes:' . $path->projectKey,
                        'view_staged_quotes:' . $path->projectKey . ':' . $path->storeKey,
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
        StagedQuotes $path,
        StagedQuoteDraft $body,
        ?Post $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): StagedQuote {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/staged-quotes',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_staged_quotes:' . $path->projectKey,
                        'manage_staged_quotes:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [201 => StagedQuote::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndID(
        ByID $path,
        Delete $query,
        ?Connector $connector = null,
    ): StagedQuote {
        /** @var StagedQuote $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/in-store/key={storeKey}/staged-quotes/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_staged_quotes:' . $path->projectKey,
                        'manage_staged_quotes:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => StagedQuote::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetResponse200::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        ByID $path,
        ?ByIDGet $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): StagedQuote {
        /** @var StagedQuote $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/staged-quotes/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_staged_quotes:' . $path->projectKey,
                        'view_staged_quotes:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => StagedQuote::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        ByID $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/staged-quotes/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_staged_quotes:' . $path->projectKey,
                        'view_staged_quotes:' . $path->projectKey . ':' . $path->storeKey,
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
        StagedQuoteUpdate $body,
        ?ByIDPost $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): StagedQuote {
        /** @var StagedQuote $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/staged-quotes/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_staged_quotes:' . $path->projectKey,
                        'manage_staged_quotes:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => StagedQuote::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
