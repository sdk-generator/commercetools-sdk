<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{CustomerGroup, CustomerGroupUpdate, ErrorResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyCustomerGroupsKeyKeyResponse200Headers, PostByProjectKeyCustomerGroupsKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPathc5215e6b;
use \CommercetoolsSDK\Query\{ExpandQuery5747c32a, ExpandVersionQuery604d1d34};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CustomerGroupsKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPathc5215e6b $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): CustomerGroup {
        /** @var CustomerGroup $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/customer-groups/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_customers:' . $path->projectKey,
                        'manage_customer_groups:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => CustomerGroup::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyCustomerGroupsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPathc5215e6b $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CustomerGroup {
        /** @var CustomerGroup $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/customer-groups/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_customers:' . $path->projectKey,
                        'view_customer_groups:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => CustomerGroup::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPathc5215e6b $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/customer-groups/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_customers:' . $path->projectKey,
                        'view_customer_groups:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyCustomerGroupsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPathc5215e6b $path,
        CustomerGroupUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CustomerGroup {
        /** @var CustomerGroup $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/customer-groups/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_customers:' . $path->projectKey,
                        'manage_customer_groups:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => CustomerGroup::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
