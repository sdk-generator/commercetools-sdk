<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, RecurrencePolicy, RecurrencePolicyUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyRecurrencePoliciesKeyKeyResponse200Headers,
    PostByProjectKeyRecurrencePoliciesKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPath3b838887;
use \CommercetoolsSDK\Query\{ExpandQuery5747c32a, ExpandVersionQuery604d1d34};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RecurrencePoliciesKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPath3b838887 $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): RecurrencePolicy {
        /** @var RecurrencePolicy $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/recurrence-policies/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_recurrence_policies:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => RecurrencePolicy::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyRecurrencePoliciesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPath3b838887 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): RecurrencePolicy {
        /** @var RecurrencePolicy $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/recurrence-policies/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_recurrence_policies:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => RecurrencePolicy::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPath3b838887 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/recurrence-policies/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_recurrence_policies:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyRecurrencePoliciesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPath3b838887 $path,
        RecurrencePolicyUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): RecurrencePolicy {
        /** @var RecurrencePolicy $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/recurrence-policies/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_recurrence_policies:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => RecurrencePolicy::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
