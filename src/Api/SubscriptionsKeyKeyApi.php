<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, Subscription, SubscriptionUpdate};
use \CommercetoolsSDK\Headers\{
    DeleteByProjectKeySubscriptionsKeyKeyResponse200Headers, GetByProjectKeySubscriptionsKeyKeyResponse200Headers,
    HeadByProjectKeySubscriptionsKeyKeyResponse200Headers, PostByProjectKeySubscriptionsKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPath0e9e1af0;
use \CommercetoolsSDK\Query\VersionQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SubscriptionsKeyKeyApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see DeleteByProjectKeySubscriptionsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function deleteByProjectKey(
        KeyProjectKeyPath0e9e1af0 $path,
        VersionQuery $query,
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
     * @see GetByProjectKeySubscriptionsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPath0e9e1af0 $path,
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
     * @see HeadByProjectKeySubscriptionsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function headByProjectKey(
        KeyProjectKeyPath0e9e1af0 $path,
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
     * @see PostByProjectKeySubscriptionsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPath0e9e1af0 $path,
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
