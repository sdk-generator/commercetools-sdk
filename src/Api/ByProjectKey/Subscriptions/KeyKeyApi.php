<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\Subscriptions;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, Subscription, SubscriptionUpdate};
use \CommercetoolsSDK\Headers\ByProjectKey\Subscriptions\KeyKey\Delete\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\Subscriptions\KeyKey\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Subscriptions\KeyKey\Head\Response200 as HeadResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Subscriptions\KeyKey\Post\Response200 as PostResponse200;
use \CommercetoolsSDK\Path\ByProjectKey\Subscriptions\KeyKey;
use \CommercetoolsSDK\Query\ByProjectKey\Subscriptions\KeyKey\Delete;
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
    ): Subscription {
        /** @var Subscription $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/subscriptions/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_subscriptions:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Subscription::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 409 => ErrorResponse::class, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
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
    ): Subscription {
        /** @var Subscription $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/subscriptions/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_subscriptions:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Subscription::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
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
            uri: '/{projectKey}/subscriptions/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_subscriptions:' . $path->projectKey,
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
        SubscriptionUpdate $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Subscription {
        /** @var Subscription $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/subscriptions/key={key}',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_subscriptions:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Subscription::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 409 => ErrorResponse::class, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
