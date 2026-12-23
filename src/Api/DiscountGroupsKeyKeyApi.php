<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{DiscountGroup, DiscountGroupUpdate, ErrorResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyDiscountGroupsKeyKeyResponse200Headers, PostByProjectKeyDiscountGroupsKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPath065ae82a;
use \CommercetoolsSDK\Query\{ExpandQuery5747c32a, ExpandVersionQuery604d1d34};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DiscountGroupsKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPath065ae82a $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): DiscountGroup {
        /** @var DiscountGroup $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/discount-groups/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_cart_discounts:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => DiscountGroup::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyDiscountGroupsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPath065ae82a $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): DiscountGroup {
        /** @var DiscountGroup $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/discount-groups/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_cart_discounts:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => DiscountGroup::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPath065ae82a $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/discount-groups/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_cart_discounts:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyDiscountGroupsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPath065ae82a $path,
        DiscountGroupUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): DiscountGroup {
        /** @var DiscountGroup $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/discount-groups/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_cart_discounts:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => DiscountGroup::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
