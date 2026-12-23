<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    ErrorResponse, ProductType, ProductTypeDraft, ProductTypePagedQueryResponse, ProductTypeUpdate
};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyProductTypesByIDResponse200Headers, GetByProjectKeyProductTypesResponse200Headers,
    PostByProjectKeyProductTypesByIDResponse200Headers, PostByProjectKeyProductTypesResponse201Headers
};
use \CommercetoolsSDK\Path\IDProjectKeyPath6600e1ac;
use \CommercetoolsSDK\Query\{
    ExpandQuery5747c32a, ExpandVersionQuery604d1d34, VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c,
    WhereQuery65fcca99
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ProductTypesApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyProductTypesResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ProductTypePagedQueryResponse {
        /** @var ProductTypePagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/product-types',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_product_types:' . $projectKey,
                        'view_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => ProductTypePagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        ?WhereQuery65fcca99 $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/product-types',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_product_types:' . $projectKey,
                        'view_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyProductTypesResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        ProductTypeDraft $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ProductType {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/product-types',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_product_types:' . $projectKey,
                        'manage_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [201 => ProductType::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndID(
        IDProjectKeyPath6600e1ac $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): ProductType {
        /** @var ProductType $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/product-types/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_product_types:' . $path->projectKey,
                        'manage_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ProductType::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyProductTypesByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPath6600e1ac $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ProductType {
        /** @var ProductType $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/product-types/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_product_types:' . $path->projectKey,
                        'view_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ProductType::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        IDProjectKeyPath6600e1ac $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/product-types/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_product_types:' . $path->projectKey,
                        'view_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyProductTypesByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyPath6600e1ac $path,
        ProductTypeUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ProductType {
        /** @var ProductType $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/product-types/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_product_types:' . $path->projectKey,
                        'manage_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => ProductType::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
