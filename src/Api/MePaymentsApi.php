<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, MyPayment, MyPaymentDraft, MyPaymentPagedQueryResponse, MyPaymentUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyMePaymentsByIDResponse200Headers, GetByProjectKeyMePaymentsResponse200Headers,
    PostByProjectKeyMePaymentsByIDResponse200Headers, PostByProjectKeyMePaymentsResponse201Headers
};
use \CommercetoolsSDK\Path\IDProjectKeyPath70beebea;
use \CommercetoolsSDK\Query\{
    ExpandQuery5747c32a, ExpandVersionQuery604d1d34, VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c,
    WhereQuery1fe1e1f6
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MePaymentsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyMePaymentsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        string $scopeId,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): MyPaymentPagedQueryResponse {
        /** @var MyPaymentPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/me/payments',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_payments:' . $projectKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => MyPaymentPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        string $scopeId,
        ?WhereQuery1fe1e1f6 $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/me/payments',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_payments:' . $projectKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyMePaymentsResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        MyPaymentDraft $body,
        string $scopeId,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): MyPayment {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/me/payments',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_payments:' . $projectKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [201 => MyPayment::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndID(
        IDProjectKeyPath70beebea $path,
        ExpandVersionQuery604d1d34 $query,
        string $scopeId,
        ?Connector $connector = null,
    ): MyPayment {
        /** @var MyPayment $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/me/payments/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_payments:' . $path->projectKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => MyPayment::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyMePaymentsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPath70beebea $path,
        string $scopeId,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): MyPayment {
        /** @var MyPayment $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/me/payments/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_payments:' . $path->projectKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => MyPayment::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        IDProjectKeyPath70beebea $path,
        string $scopeId,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/me/payments/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_payments:' . $path->projectKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyMePaymentsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyPath70beebea $path,
        MyPaymentUpdate $body,
        string $scopeId,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): MyPayment {
        /** @var MyPayment $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/me/payments/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_my_payments:' . $path->projectKey,
                        'customer_id:' . $scopeId,
                        'anonymous_id:' . $scopeId,
                    ],
                ],
            ],
            responses: [200 => MyPayment::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
