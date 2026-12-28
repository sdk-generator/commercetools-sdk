<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    ErrorResponse, Subscription, SubscriptionDraft, SubscriptionPagedQueryResponse, SubscriptionUpdate
};
use \CommercetoolsSDK\Headers\ByProjectKey\Subscriptions\ByID\Delete\Response200 as DeleteResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Subscriptions\ByID\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Subscriptions\ByID\Head\Response200 as ByIDHeadResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Subscriptions\ByID\Post\Response200 as PostResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Subscriptions\Get\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\Subscriptions\Head\Response200 as HeadResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Subscriptions\Post\Response201;
use \CommercetoolsSDK\Path\ByProjectKey\Subscriptions\ByID;
use \CommercetoolsSDK\Query\ByProjectKey\Subscriptions\{Get, Head};
use \CommercetoolsSDK\Query\ByProjectKey\Subscriptions\ByID\Delete;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SubscriptionsApi extends CommercetoolsSDK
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
     * @see Response201::fromResponse() HTTP 201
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
     * @see DeleteResponse200::fromResponse() HTTP 200
     */
    public static function deleteByProjectKeyAndID(
        ByID $path,
        Delete $query,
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
     * @see GetResponse200::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        ByID $path,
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
     * @see ByIDHeadResponse200::fromResponse() HTTP 200
     */
    public static function headByProjectKeyAndID(
        ByID $path,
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
     * @see PostResponse200::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        ByID $path,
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
