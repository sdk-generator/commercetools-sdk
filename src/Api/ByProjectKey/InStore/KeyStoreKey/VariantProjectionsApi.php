<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api\ByProjectKey\InStore\KeyStoreKey;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, VariantProjection, VariantProjectionPagedQueryResponse};
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\VariantProjections\ByID\Get\Response200 as GetResponse200;
use \CommercetoolsSDK\Headers\ByProjectKey\InStore\KeyStoreKey\VariantProjections\Get\Response200;
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\VariantProjections;
use \CommercetoolsSDK\Path\ByProjectKey\InStore\KeyStoreKey\VariantProjections\ByID;
use \CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\VariantProjections\{Get, Head};
use \CommercetoolsSDK\Query\ByProjectKey\InStore\KeyStoreKey\VariantProjections\ByID\{Get as ByIDGet, Head as ByIDHead};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VariantProjectionsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        VariantProjections $path,
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): VariantProjectionPagedQueryResponse {
        /** @var VariantProjectionPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/variant-projections',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                        'view_published_products:' . $path->projectKey,
                        'view_products:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => VariantProjectionPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        VariantProjections $path,
        ?Head $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/variant-projections',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                        'view_published_products:' . $path->projectKey,
                        'view_products:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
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
    ): VariantProjection {
        /** @var VariantProjection $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/variant-projections/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                        'view_published_products:' . $path->projectKey,
                        'view_products:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => VariantProjection::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKeyAndID(
        ByID $path,
        ?ByIDHead $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/in-store/key={storeKey}/variant-projections/{ID}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                        'view_published_products:' . $path->projectKey,
                        'view_products:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }
}
