<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, Extension, ExtensionUpdate};
use \CommercetoolsSDK\Headers\{
    DeleteByProjectKeyExtensionsKeyKeyResponse200Headers, GetByProjectKeyExtensionsKeyKeyResponse200Headers,
    HeadByProjectKeyExtensionsKeyKeyResponse200Headers, PostByProjectKeyExtensionsKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPath4cf9eca7;
use \CommercetoolsSDK\Query\VersionQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ExtensionsKeyKeyApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see DeleteByProjectKeyExtensionsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function deleteByProjectKey(
        KeyProjectKeyPath4cf9eca7 $path,
        VersionQuery $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Extension {
        /** @var Extension $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/extensions/key={key}',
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
     * @see GetByProjectKeyExtensionsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPath4cf9eca7 $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Extension {
        /** @var Extension $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/extensions/key={key}',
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
     * @see HeadByProjectKeyExtensionsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function headByProjectKey(
        KeyProjectKeyPath4cf9eca7 $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/extensions/key={key}',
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
     * @see PostByProjectKeyExtensionsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPath4cf9eca7 $path,
        ExtensionUpdate $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Extension {
        /** @var Extension $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/extensions/key={key}',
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
