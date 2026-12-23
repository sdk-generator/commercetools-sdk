<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    ErrorResponse, RecurrencePolicy, RecurrencePolicyDraft, RecurrencePolicyPagedQueryResponse, RecurrencePolicyUpdate
};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyRecurrencePoliciesByIDResponse200Headers, GetByProjectKeyRecurrencePoliciesResponse200Headers,
    PostByProjectKeyRecurrencePoliciesByIDResponse200Headers, PostByProjectKeyRecurrencePoliciesResponse201Headers
};
use \CommercetoolsSDK\Path\IDProjectKeyPath0653574d;
use \CommercetoolsSDK\Query\{
    ExpandQuery5747c32a, ExpandVersionQuery604d1d34, VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c,
    WhereQuery1fe1e1f6
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RecurrencePoliciesApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyRecurrencePoliciesResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): RecurrencePolicyPagedQueryResponse {
        /** @var RecurrencePolicyPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/recurrence-policies',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_recurrence_policies:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => RecurrencePolicyPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        ?WhereQuery1fe1e1f6 $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/recurrence-policies',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_recurrence_policies:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyRecurrencePoliciesResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        RecurrencePolicyDraft $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): RecurrencePolicy {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/recurrence-policies',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_recurrence_policies:' . $projectKey,
                    ],
                ],
            ],
            responses: [201 => RecurrencePolicy::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndID(
        IDProjectKeyPath0653574d $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): RecurrencePolicy {
        /** @var RecurrencePolicy $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/recurrence-policies/{ID}',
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
     * @see GetByProjectKeyRecurrencePoliciesByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPath0653574d $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): RecurrencePolicy {
        /** @var RecurrencePolicy $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/recurrence-policies/{ID}',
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

    public static function headByProjectKeyAndID(
        IDProjectKeyPath0653574d $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/recurrence-policies/{ID}',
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
     * @see PostByProjectKeyRecurrencePoliciesByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyPath0653574d $path,
        RecurrencePolicyUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): RecurrencePolicy {
        /** @var RecurrencePolicy $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/recurrence-policies/{ID}',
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
