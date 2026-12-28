<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    DiscountCode, DiscountCodeDraft, DiscountCodePagedQueryResponse, DiscountCodeUpdate, ErrorResponse
};
use \CommercetoolsSDK\Headers\ByProjectKey\DiscountCodes\ByID\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\DiscountCodes\ByID\Post\Response200 as PostResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\DiscountCodes\Get\Response200;
use \CommercetoolsSDK\Headers\ByProjectKey\DiscountCodes\Post\Response201;
use \CommercetoolsSDK\Path\ByProjectKey\DiscountCodes\ByID;
use \CommercetoolsSDK\Query\ByProjectKey\DiscountCodes\{Get, Head, Post};
use \CommercetoolsSDK\Query\ByProjectKey\DiscountCodes\ByID\{Delete, Get as ByIDGet, Post as ByIDPost};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DiscountCodesApi extends CommercetoolsSDK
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
    ): DiscountCodePagedQueryResponse {
        /** @var DiscountCodePagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/discount-codes',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_discount_codes:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => DiscountCodePagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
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
            uri: '/{projectKey}/discount-codes',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_discount_codes:' . $projectKey,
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
        DiscountCodeDraft $body,
        ?Post $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): DiscountCode {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/discount-codes',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_discount_codes:' . $projectKey,
                    ],
                ],
            ],
            responses: [201 => DiscountCode::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndID(
        ByID $path,
        Delete $query,
        ?Connector $connector = null,
    ): DiscountCode {
        /** @var DiscountCode $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/discount-codes/{ID}',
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
     * @see GetResponse200::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        ByID $path,
        ?ByIDGet $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): DiscountCode {
        /** @var DiscountCode $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/discount-codes/{ID}',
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

    public static function headByProjectKeyAndID(
        ByID $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/discount-codes/{ID}',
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
     * @see PostResponse200::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        ByID $path,
        DiscountCodeUpdate $body,
        ?ByIDPost $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): DiscountCode {
        /** @var DiscountCode $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/discount-codes/{ID}',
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
