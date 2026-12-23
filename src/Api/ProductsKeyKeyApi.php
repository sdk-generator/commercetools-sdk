<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, Product, ProductUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyProductsKeyKeyResponse200Headers, PostByProjectKeyProductsKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPath2f58d021;
use \CommercetoolsSDK\Query\{
    ExpandPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPriceCustomerGroupAssignmentsPriceR78a8238fc4cd4216,
    ExpandPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPriceCustomerGroupAssignmentsPriceRcc0745c45eeda86e
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ProductsKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPath2f58d021 $path,
        ExpandPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPriceCustomerGroupAssignmentsPriceR78a8238fc4cd4216 $query,
        ?Connector $connector = null,
    ): Product {
        /** @var Product $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/products/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Product::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyProductsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPath2f58d021 $path,
        ?ExpandPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPriceCustomerGroupAssignmentsPriceRcc0745c45eeda86e $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Product {
        /** @var Product $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/products/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => Product::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPath2f58d021 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/products/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyProductsKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPath2f58d021 $path,
        ProductUpdate $body,
        ?ExpandPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPriceCustomerGroupAssignmentsPriceRcc0745c45eeda86e $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Product {
        /** @var Product $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/products/key={key}',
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
            ],
            responses: [200 => Product::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
