<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{Customer, CustomerUpdate, ErrorResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyCustomersKeyKeyResponse200Headers, PostByProjectKeyCustomersKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPathd8495cff;
use \CommercetoolsSDK\Query\{DataErasureExpandVersionQuery5f28cdd2, ExpandQuery5747c32a};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CustomersKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPathd8495cff $path,
        DataErasureExpandVersionQuery5f28cdd2 $query,
        ?Connector $connector = null,
    ): Customer {
        /** @var Customer $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/customers/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_customers:' . $path->projectKey,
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
     * @see GetByProjectKeyCustomersKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPathd8495cff $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Customer {
        /** @var Customer $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/customers/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_customers:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Customer::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPathd8495cff $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/customers/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_customers:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyCustomersKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPathd8495cff $path,
        CustomerUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Customer {
        /** @var Customer $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/customers/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_customers:' . $path->projectKey,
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
