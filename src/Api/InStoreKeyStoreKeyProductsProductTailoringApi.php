<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, ProductTailoring, ProductTailoringUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyInStoreKeyStoreKeyProductsByProductIDProductTailoringResponse200Headers,
    PostByProjectKeyInStoreKeyStoreKeyProductsByProductIDProductTailoringResponse200Headers
};
use \CommercetoolsSDK\Path\ProductIDProjectKeyStoreKeyPath;
use \CommercetoolsSDK\Query\{ExpandQuery5747c32a, ExpandVersionQuery604d1d34};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class InStoreKeyStoreKeyProductsProductTailoringApi extends CommercetoolsSDK
{
    public static function deleteByProjectKeyAndProductID(
        ProductIDProjectKeyStoreKeyPath $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): ProductTailoring {
        /** @var ProductTailoring $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/in-store/key={storeKey}/products/{productID}/product-tailoring',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $path->projectKey,
                        'manage_products:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => ProductTailoring::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyInStoreKeyStoreKeyProductsByProductIDProductTailoringResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndProductID(
        ProductIDProjectKeyStoreKeyPath $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ProductTailoring {
        /** @var ProductTailoring $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/in-store/key={storeKey}/products/{productID}/product-tailoring',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                        'view_products:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => ProductTailoring::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyInStoreKeyStoreKeyProductsByProductIDProductTailoringResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndProductID(
        ProductIDProjectKeyStoreKeyPath $path,
        ProductTailoringUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ProductTailoring {
        /** @var ProductTailoring $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/in-store/key={storeKey}/products/{productID}/product-tailoring',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $path->projectKey,
                        'manage_products:' . $path->projectKey . ':' . $path->storeKey,
                    ],
                ],
            ],
            responses: [200 => ProductTailoring::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
