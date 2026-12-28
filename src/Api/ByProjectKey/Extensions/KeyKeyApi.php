<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Extensions;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, Extension, ExtensionUpdate};
use \CommercetoolsSDK\Headers\ByProjectKey\Extensions\KeyKey\Delete\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\Extensions\KeyKey\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Extensions\KeyKey\Head\Response200 as HeadResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Extensions\KeyKey\Post\Response200 as PostResponse200;
use \CommercetoolsSDK\Path\ByProjectKey\Extensions\KeyKey;
use \CommercetoolsSDK\Query\ByProjectKey\Extensions\KeyKey\Delete;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class KeyKeyApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function deleteByProjectKey(
        KeyKey $path,
        Delete $query,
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
     * @see GetResponse200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyKey $path,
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
     * @see HeadResponse200::fromResponse() HTTP 200
     */
    public static function headByProjectKey(
        KeyKey $path,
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
     * @see PostResponse200::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyKey $path,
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
