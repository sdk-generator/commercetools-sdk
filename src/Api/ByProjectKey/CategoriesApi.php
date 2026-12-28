<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{Category, CategoryDraft, CategoryPagedQueryResponse, CategoryUpdate, ErrorResponse};
use \CommercetoolsSDK\Headers\ByProjectKey\Categories\ByID\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Categories\ByID\Post\Response200 as PostResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\Categories\Get\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\Categories\Post\Response201;
use \CommercetoolsSDK\Path\ByProjectKey\Categories\ByID;
use \CommercetoolsSDK\Query\ByProjectKey\Categories\{Get, Head, Post};
use \CommercetoolsSDK\Query\ByProjectKey\Categories\ByID\{Delete, Get as ByIDGet, Post as ByIDPost};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CategoriesApi extends CommercetoolsSDK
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
        ?Head $query = null,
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
     * @see Response201::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        CategoryDraft $body,
        ?Post $query = null,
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
        ByID $path,
        Delete $query,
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
     * @see GetResponse200::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        ByID $path,
        ?ByIDGet $query = null,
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
        ByID $path,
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
     * @see PostResponse200::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        ByID $path,
        CategoryUpdate $body,
        ?ByIDPost $query = null,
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
