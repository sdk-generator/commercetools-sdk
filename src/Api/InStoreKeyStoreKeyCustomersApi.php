<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    Customer, CustomerDraft, CustomerPagedQueryResponse, CustomerSignInResult, CustomerUpdate, ErrorResponse
};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyInStoreKeyStoreKeyCustomersByIDResponse200Headers,
    GetByProjectKeyInStoreKeyStoreKeyCustomersResponse200Headers,
    PostByProjectKeyInStoreKeyStoreKeyCustomersByIDResponse200Headers,
    PostByProjectKeyInStoreKeyStoreKeyCustomersResponse201Headers
};
use \CommercetoolsSDK\Path\{IDProjectKeyStoreKeyPathe40f98c0, ProjectKeyStoreKeyPath};
use \CommercetoolsSDK\Query\{
    DataErasureExpandVersionQuery5f28cdd2, ExpandQuery5747c32a,
    VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c, WhereQuery1fe1e1f6
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InStoreKeyStoreKeyCustomersApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInStoreKeyStoreKeyCustomersResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        ProjectKeyStoreKeyPath $path,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CustomerPagedQueryResponse {
        /** @var CustomerPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/customers',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_customers:' . $path->projectKey,
                        'view_customers:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => CustomerPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        ProjectKeyStoreKeyPath $path,
        ?WhereQuery1fe1e1f6 $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/customers',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_customers:' . $path->projectKey,
                        'view_customers:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyInStoreKeyStoreKeyCustomersResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        ProjectKeyStoreKeyPath $path,
        CustomerDraft $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CustomerSignInResult {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/customers',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_customers:' . $path->projectKey,
                        'manage_customers:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [201 => CustomerSignInResult::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndID(
        IDProjectKeyStoreKeyPathe40f98c0 $path,
        DataErasureExpandVersionQuery5f28cdd2 $query,
        ?Connector $connector = null,
    ): Customer {
        /** @var Customer $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/in-store/key={storeKey}/customers/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_customers:' . $path->projectKey,
                        'manage_customers:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => Customer::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInStoreKeyStoreKeyCustomersByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyStoreKeyPathe40f98c0 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Customer {
        /** @var Customer $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/customers/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_customers:' . $path->projectKey,
                        'view_customers:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => Customer::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        IDProjectKeyStoreKeyPathe40f98c0 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/customers/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_customers:' . $path->projectKey,
                        'view_customers:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyInStoreKeyStoreKeyCustomersByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyStoreKeyPathe40f98c0 $path,
        CustomerUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Customer {
        /** @var Customer $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/customers/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_customers:' . $path->projectKey,
                        'manage_customers:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => Customer::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
