<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    AttributeGroup, AttributeGroupDraft, AttributeGroupPagedQueryResponse, AttributeGroupUpdate, ErrorResponse
};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyAttributeGroupsByIDResponse200Headers, GetByProjectKeyAttributeGroupsResponse200Headers,
    PostByProjectKeyAttributeGroupsByIDResponse200Headers, PostByProjectKeyAttributeGroupsResponse201Headers
};
use \CommercetoolsSDK\Path\IDProjectKeyPath3169f2a9;
use \CommercetoolsSDK\Query\{
    ExpandQuery5747c32a, ExpandVersionQuery604d1d34, HeadByProjectKeyAttributeGroupsQuery,
    VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class AttributeGroupsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyAttributeGroupsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): AttributeGroupPagedQueryResponse {
        /** @var AttributeGroupPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/attribute-groups',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_attribute_groups:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => AttributeGroupPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        ?HeadByProjectKeyAttributeGroupsQuery $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/attribute-groups',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_attribute_groups:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyAttributeGroupsResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        AttributeGroupDraft $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): AttributeGroup {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/attribute-groups',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_attribute_groups:' . $projectKey,
                    ],
                ],
            ],
            responses: [201 => AttributeGroup::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndID(
        IDProjectKeyPath3169f2a9 $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): AttributeGroup {
        /** @var AttributeGroup $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/attribute-groups/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_attribute_groups:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => AttributeGroup::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyAttributeGroupsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPath3169f2a9 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): AttributeGroup {
        /** @var AttributeGroup $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/attribute-groups/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_attribute_groups:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => AttributeGroup::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        IDProjectKeyPath3169f2a9 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/attribute-groups/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_attribute_groups:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyAttributeGroupsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyPath3169f2a9 $path,
        AttributeGroupUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): AttributeGroup {
        /** @var AttributeGroup $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/attribute-groups/{ID}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_attribute_groups:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => AttributeGroup::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
