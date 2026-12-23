<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{DiscountCode, DiscountCodeUpdate, ErrorResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyDiscountCodesKeyKeyResponse200Headers, PostByProjectKeyDiscountCodesKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPathae907d51;
use \CommercetoolsSDK\Query\{DataErasureExpandVersionQuery5f28cdd2, ExpandQuery5747c32a};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DiscountCodesKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPathae907d51 $path,
        DataErasureExpandVersionQuery5f28cdd2 $query,
        ?Connector $connector = null,
    ): DiscountCode {
        /** @var DiscountCode $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/discount-codes/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_discount_codes:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => DiscountCode::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyDiscountCodesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPathae907d51 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): DiscountCode {
        /** @var DiscountCode $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/discount-codes/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_discount_codes:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => DiscountCode::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPathae907d51 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/discount-codes/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_discount_codes:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyDiscountCodesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPathae907d51 $path,
        DiscountCodeUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): DiscountCode {
        /** @var DiscountCode $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/discount-codes/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_discount_codes:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => DiscountCode::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
