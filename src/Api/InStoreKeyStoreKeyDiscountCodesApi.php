<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{DiscountCode, DiscountCodePagedQueryResponse, ErrorResponse};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyInStoreKeyStoreKeyDiscountCodesByIDResponse200Headers,
    GetByProjectKeyInStoreKeyStoreKeyDiscountCodesResponse200Headers
};
use \CommercetoolsSDK\Path\{IDProjectKeyStoreKeyPath62fedde9, ProjectKeyStoreKeyPath};
use \CommercetoolsSDK\Query\{
    ExpandQuery5747c32a, VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c, WhereQuery1fe1e1f6
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InStoreKeyStoreKeyDiscountCodesApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInStoreKeyStoreKeyDiscountCodesResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        ProjectKeyStoreKeyPath $path,
        ?VarAZAZ09ExpandLimitOffsetSortWhereWithTotalQueryaa2f095c $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): DiscountCodePagedQueryResponse {
        /** @var DiscountCodePagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/discount-codes',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_discount_codes:' . $path->projectKey,
                        'view_discount_codes:' . $path->projectKey . ':' . $path->storeKey,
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
        ProjectKeyStoreKeyPath $path,
        ?WhereQuery1fe1e1f6 $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/discount-codes',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_discount_codes:' . $path->projectKey,
                        'view_discount_codes:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInStoreKeyStoreKeyDiscountCodesByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyStoreKeyPath62fedde9 $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): DiscountCode {
        /** @var DiscountCode $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/discount-codes/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_discount_codes:' . $path->projectKey,
                        'view_discount_codes:' . $path->projectKey . ':' . $path->storeKey,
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
        IDProjectKeyStoreKeyPath62fedde9 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/discount-codes/{ID}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_discount_codes:' . $path->projectKey,
                        'view_discount_codes:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }
}
