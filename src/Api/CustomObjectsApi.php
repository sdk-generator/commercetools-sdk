<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{CustomObject, CustomObjectDraft, CustomObjectPagedQueryResponse, ErrorResponse};
use \CommercetoolsSDK\Headers\{
    DeleteByProjectKeyCustomObjectsByContainerByKeyResponse200Headers,
    GetByProjectKeyCustomObjectsByContainerByKeyResponse200Headers,
    GetByProjectKeyCustomObjectsByContainerResponse200Headers, GetByProjectKeyCustomObjectsResponse200Headers,
    PostByProjectKeyCustomObjectsResponse201Headers
};
use \CommercetoolsSDK\Path\{ContainerKeyProjectKeyPath, ContainerProjectKeyPath};
use \CommercetoolsSDK\Query\{
    DeleteByProjectKeyCustomObjectsByContainerByKeyQuery, ExpandQuerydc46e6b7,
    GetByProjectKeyCustomObjectsByContainerQuery, HeadByProjectKeyCustomObjectsQuery,
    VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CustomObjectsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyCustomObjectsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CustomObjectPagedQueryResponse {
        /** @var CustomObjectPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/custom-objects',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $projectKey,
                        'view_orders:' . $projectKey,
                        'view_customers:' . $projectKey,
                        'view_key_value_documents:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => CustomObjectPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        ?HeadByProjectKeyCustomObjectsQuery $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/custom-objects',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $projectKey,
                        'view_orders:' . $projectKey,
                        'view_customers:' . $projectKey,
                        'view_key_value_documents:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyCustomObjectsResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        CustomObjectDraft $body,
        ?ExpandQuerydc46e6b7 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CustomObject {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/custom-objects',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $projectKey,
                        'manage_orders:' . $projectKey,
                        'manage_customers:' . $projectKey,
                        'manage_key_value_documents:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => CustomObject::class, 201 => CustomObject::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyCustomObjectsByContainerResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndContainer(
        ContainerProjectKeyPath $path,
        ?GetByProjectKeyCustomObjectsByContainerQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CustomObjectPagedQueryResponse {
        /** @var CustomObjectPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/custom-objects/{container}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                        'view_orders:' . $path->projectKey,
                        'view_customers:' . $path->projectKey,
                        'view_key_value_documents:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => CustomObjectPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see DeleteByProjectKeyCustomObjectsByContainerByKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function deleteByProjectKeyAndContainerAndKey(
        ContainerKeyProjectKeyPath $path,
        ?DeleteByProjectKeyCustomObjectsByContainerByKeyQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CustomObject {
        /** @var CustomObject $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/custom-objects/{container}/{key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $path->projectKey,
                        'manage_orders:' . $path->projectKey,
                        'manage_customers:' . $path->projectKey,
                        'manage_key_value_documents:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => CustomObject::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 409 => ErrorResponse::class, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyCustomObjectsByContainerByKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndContainerAndKey(
        ContainerKeyProjectKeyPath $path,
        ?ExpandQuerydc46e6b7 $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): CustomObject {
        /** @var CustomObject $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/custom-objects/{container}/{key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                        'view_orders:' . $path->projectKey,
                        'view_customers:' . $path->projectKey,
                        'view_key_value_documents:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => CustomObject::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
