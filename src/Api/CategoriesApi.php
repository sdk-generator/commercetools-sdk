<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{Category, CategoryDraft, CategoryPagedQueryResponse, CategoryUpdate, ErrorResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyCategoriesByIDResponse200Headers, GetByProjectKeyCategoriesResponse200Headers,
    PostByProjectKeyCategoriesByIDResponse200Headers, PostByProjectKeyCategoriesResponse201Headers
};
use \CommercetoolsSDK\Path\IDProjectKeyPath123d1374;
use \CommercetoolsSDK\Query\{
    ExpandQuery5747c32a, ExpandVersionQuery604d1d34, HeadByProjectKeyCategoriesQuery,
    VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CategoriesApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyCategoriesResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CategoryPagedQueryResponse {
        /** @var CategoryPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/categories',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $projectKey,
                    ],
                ],
                [
                    'oauth_2_0' => [
                        'view_categories:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => CategoryPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        ?HeadByProjectKeyCategoriesQuery $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/categories',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $projectKey,
                        'view_categories:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyCategoriesResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        CategoryDraft $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Category {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/categories',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $projectKey,
                    ],
                ],
                [
                    'oauth_2_0' => [
                        'manage_categories:' . $projectKey,
                    ],
                ],
            ],
            responses: [201 => Category::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndID(
        IDProjectKeyPath123d1374 $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): Category {
        /** @var Category $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/categories/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $path->projectKey,
                    ],
                ],
                [
                    'oauth_2_0' => [
                        'manage_categories:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Category::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyCategoriesByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPath123d1374 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Category {
        /** @var Category $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/categories/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                    ],
                ],
                [
                    'oauth_2_0' => [
                        'view_categories:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Category::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        IDProjectKeyPath123d1374 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/categories/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                        'view_categories:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyCategoriesByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyPath123d1374 $path,
        CategoryUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Category {
        /** @var Category $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/categories/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $path->projectKey,
                    ],
                ],
                [
                    'oauth_2_0' => [
                        'manage_categories:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Category::class, 202 => Category::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
