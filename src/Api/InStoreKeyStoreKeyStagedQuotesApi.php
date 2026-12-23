<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    ErrorResponse, StagedQuote, StagedQuoteDraft, StagedQuotePagedQueryResponse, StagedQuoteUpdate
};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyInStoreKeyStoreKeyStagedQuotesByIDResponse200Headers,
    GetByProjectKeyInStoreKeyStoreKeyStagedQuotesResponse200Headers,
    PostByProjectKeyInStoreKeyStoreKeyStagedQuotesByIDResponse200Headers,
    PostByProjectKeyInStoreKeyStoreKeyStagedQuotesResponse201Headers
};
use \CommercetoolsSDK\Path\{IDProjectKeyStoreKeyPath24fe1b07, ProjectKeyStoreKeyPath};
use \CommercetoolsSDK\Query\{
    DataErasureExpandVersionQuery5f28cdd2, ExpandQuery5747c32a,
    VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c, WhereQuery1fe1e1f6
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InStoreKeyStoreKeyStagedQuotesApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInStoreKeyStoreKeyStagedQuotesResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        ProjectKeyStoreKeyPath $path,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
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
        ProjectKeyStoreKeyPath $path,
        ?WhereQuery1fe1e1f6 $query = null,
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
     * @see PostByProjectKeyInStoreKeyStoreKeyStagedQuotesResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        ProjectKeyStoreKeyPath $path,
        StagedQuoteDraft $body,
        ?ExpandQuery5747c32a $query = null,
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
        IDProjectKeyStoreKeyPath24fe1b07 $path,
        DataErasureExpandVersionQuery5f28cdd2 $query,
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
     * @see GetByProjectKeyInStoreKeyStoreKeyStagedQuotesByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyStoreKeyPath24fe1b07 $path,
        ?ExpandQuery5747c32a $query = null,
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
        IDProjectKeyStoreKeyPath24fe1b07 $path,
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
     * @see PostByProjectKeyInStoreKeyStoreKeyStagedQuotesByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyStoreKeyPath24fe1b07 $path,
        StagedQuoteUpdate $body,
        ?ExpandQuery5747c32a $query = null,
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
