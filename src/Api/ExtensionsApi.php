<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, Extension, ExtensionDraft, ExtensionPagedQueryResponse, ExtensionUpdate};
use \CommercetoolsSDK\Headers\{
    DeleteByProjectKeyExtensionsByIDResponse200Headers, GetByProjectKeyExtensionsByIDResponse200Headers,
    GetByProjectKeyExtensionsResponse200Headers, HeadByProjectKeyExtensionsByIDResponse200Headers,
    HeadByProjectKeyExtensionsResponse200Headers, PostByProjectKeyExtensionsByIDResponse200Headers,
    PostByProjectKeyExtensionsResponse201Headers
};
use \CommercetoolsSDK\Path\IDProjectKeyPathc6cffdc0;
use \CommercetoolsSDK\Query\{
    HeadByProjectKeyExtensionsQuery, VarAZAZ09LimitOffsetSortWhereWithTotalQuery, VersionQuery
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ExtensionsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyExtensionsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?VarAZAZ09LimitOffsetSortWhereWithTotalQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ExtensionPagedQueryResponse {
        /** @var ExtensionPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/extensions',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_extensions:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => ExtensionPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see HeadByProjectKeyExtensionsResponse200Headers::fromResponse() HTTP 200
     */
    public static function headByProjectKey(
        string $projectKey,
        ?HeadByProjectKeyExtensionsQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/extensions',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_extensions:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 400 => null, 401 => null, 403 => null, 404 => null, 500 => null, 502 => null, 503 => null],
            onResponse: $onResponse,
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyExtensionsResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        ExtensionDraft $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Extension {
        /** @var Extension $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/extensions',
            path: new UriParams(['projectKey' => $projectKey]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_extensions:' . $projectKey,
                    ],
                ],
            ],
            responses: [201 => Extension::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see DeleteByProjectKeyExtensionsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function deleteByProjectKeyAndID(
        IDProjectKeyPathc6cffdc0 $path,
        VersionQuery $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Extension {
        /** @var Extension $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/extensions/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_extensions:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Extension::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 409 => ErrorResponse::class, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyExtensionsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPathc6cffdc0 $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Extension {
        /** @var Extension $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/extensions/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_extensions:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Extension::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see HeadByProjectKeyExtensionsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function headByProjectKeyAndID(
        IDProjectKeyPathc6cffdc0 $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/extensions/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_extensions:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 400 => null, 401 => null, 403 => null, 404 => null, 500 => null, 502 => null, 503 => null],
            onResponse: $onResponse,
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyExtensionsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyPathc6cffdc0 $path,
        ExtensionUpdate $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Extension {
        /** @var Extension $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/extensions/{ID}',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_extensions:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Extension::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 409 => ErrorResponse::class, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
