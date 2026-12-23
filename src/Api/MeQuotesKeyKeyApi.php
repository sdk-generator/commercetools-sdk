<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, MyQuoteUpdate, Quote};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyMeQuotesKeyKeyResponse200Headers, PostByProjectKeyMeQuotesKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPath61a7e26f;
use \CommercetoolsSDK\Query\ExpandQuery5747c32a;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MeQuotesKeyKeyApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyMeQuotesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPath61a7e26f $path,
        string $scopeId,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Quote {
        /** @var Quote $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/me/quotes/key={key}',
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

    public static function headByProjectKey(
        KeyProjectKeyPath61a7e26f $path,
        string $scopeId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/me/quotes/key={key}',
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
     * @see PostByProjectKeyMeQuotesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPath61a7e26f $path,
        MyQuoteUpdate $body,
        string $scopeId,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Quote {
        /** @var Quote $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/me/quotes/key={key}',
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
