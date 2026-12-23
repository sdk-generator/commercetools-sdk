<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{AttributeGroup, AttributeGroupUpdate, ErrorResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyAttributeGroupsKeyKeyResponse200Headers, PostByProjectKeyAttributeGroupsKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPathf12a3231;
use \CommercetoolsSDK\Query\{ExpandQuery5747c32a, ExpandVersionQuery604d1d34};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AttributeGroupsKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPathf12a3231 $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): AttributeGroup {
        /** @var AttributeGroup $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/attribute-groups/key={key}',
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
     * @see GetByProjectKeyAttributeGroupsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPathf12a3231 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): AttributeGroup {
        /** @var AttributeGroup $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/attribute-groups/key={key}',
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

    public static function headByProjectKey(
        KeyProjectKeyPathf12a3231 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/attribute-groups/key={key}',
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
     * @see PostByProjectKeyAttributeGroupsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPathf12a3231 $path,
        AttributeGroupUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): AttributeGroup {
        /** @var AttributeGroup $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/attribute-groups/key={key}',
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
