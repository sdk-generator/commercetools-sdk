<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, Extension, ExtensionDraft, ExtensionPagedQueryResponse, ExtensionUpdate};
use \CommercetoolsSDK\Headers\ByProjectKey\Extensions\ByID\Delete\Response200 as DeleteResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Extensions\ByID\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Extensions\ByID\Head\Response200 as ByIDHeadResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Extensions\ByID\Post\Response200 as PostResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Extensions\Get\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\Extensions\Head\Response200 as HeadResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Extensions\Post\Response201;
use \CommercetoolsSDK\Path\ByProjectKey\Extensions\ByID;
use \CommercetoolsSDK\Query\ByProjectKey\Extensions\{Get, Head};
use \CommercetoolsSDK\Query\ByProjectKey\Extensions\ByID\Delete;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ExtensionsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?Get $query = null,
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
     * @see HeadResponse200::fromResponse() HTTP 200
     */
    public static function headByProjectKey(
        string $projectKey,
        ?Head $query = null,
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
     * @see Response201::fromResponse() HTTP 201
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
     * @see DeleteResponse200::fromResponse() HTTP 200
     */
    public static function deleteByProjectKeyAndID(
        ByID $path,
        Delete $query,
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
     * @see GetResponse200::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        ByID $path,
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
     * @see ByIDHeadResponse200::fromResponse() HTTP 200
     */
    public static function headByProjectKeyAndID(
        ByID $path,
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
     * @see PostResponse200::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        ByID $path,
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
