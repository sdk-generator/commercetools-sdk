<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    ErrorResponse, Subscription, SubscriptionDraft, SubscriptionPagedQueryResponse, SubscriptionUpdate
};
use \CommercetoolsSDK\Headers\{
    DeleteByProjectKeySubscriptionsByIDResponse200Headers, GetByProjectKeySubscriptionsByIDResponse200Headers,
    GetByProjectKeySubscriptionsResponse200Headers, HeadByProjectKeySubscriptionsByIDResponse200Headers,
    HeadByProjectKeySubscriptionsResponse200Headers, PostByProjectKeySubscriptionsByIDResponse200Headers,
    PostByProjectKeySubscriptionsResponse201Headers
};
use \CommercetoolsSDK\Path\IDProjectKeyPath6816bfff;
use \CommercetoolsSDK\Query\{
    HeadByProjectKeySubscriptionsQuery, VarAZAZ09LimitOffsetSortWhereWithTotalQuery, VersionQuery
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SubscriptionsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeySubscriptionsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?VarAZAZ09LimitOffsetSortWhereWithTotalQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): SubscriptionPagedQueryResponse {
        /** @var SubscriptionPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/subscriptions',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_subscriptions:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => SubscriptionPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see HeadByProjectKeySubscriptionsResponse200Headers::fromResponse() HTTP 200
     */
    public static function headByProjectKey(
        string $projectKey,
        ?HeadByProjectKeySubscriptionsQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/subscriptions',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_subscriptions:' . $projectKey,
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
     * @see PostByProjectKeySubscriptionsResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        SubscriptionDraft $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Subscription {
        /** @var Subscription $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/subscriptions',
            path: new UriParams(['projectKey' => $projectKey]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_subscriptions:' . $projectKey,
                    ],
                ],
            ],
            responses: [201 => Subscription::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see DeleteByProjectKeySubscriptionsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function deleteByProjectKeyAndID(
        IDProjectKeyPath6816bfff $path,
        VersionQuery $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Subscription {
        /** @var Subscription $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/subscriptions/{ID}',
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
     * @see GetByProjectKeySubscriptionsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPath6816bfff $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Subscription {
        /** @var Subscription $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/subscriptions/{ID}',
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
     * @see HeadByProjectKeySubscriptionsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function headByProjectKeyAndID(
        IDProjectKeyPath6816bfff $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/subscriptions/{ID}',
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
     * @see PostByProjectKeySubscriptionsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyPath6816bfff $path,
        SubscriptionUpdate $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Subscription {
        /** @var Subscription $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/subscriptions/{ID}',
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
