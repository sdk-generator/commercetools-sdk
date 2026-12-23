<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, Product, ProductDraft, ProductPagedQueryResponse, ProductUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyProductsByIDResponse200Headers, GetByProjectKeyProductsResponse200Headers,
    PostByProjectKeyProductsByIDResponse200Headers, PostByProjectKeyProductsResponse201Headers
};
use \CommercetoolsSDK\Path\IDProjectKeyPathcad506d5;
use \CommercetoolsSDK\Query\{
    ExpandPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPriceCustomerGroupAssignmentsPriceR78a8238fc4cd4216,
    ExpandPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPriceCustomerGroupAssignmentsPriceRcc0745c45eeda86e,
    GetByProjectKeyProductsQuery, HeadByProjectKeyProductsQuery
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ProductsApi extends CommercetoolsSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyProductsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        string $projectKey,
        ?GetByProjectKeyProductsQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ProductPagedQueryResponse {
        /** @var ProductPagedQueryResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/products',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $projectKey,
                        'view_published_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => ProductPagedQueryResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        string $projectKey,
        ?HeadByProjectKeyProductsQuery $query = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/products',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyProductsResponse201Headers::fromResponse() HTTP 201
     */
    public static function postByProjectKey(
        string $projectKey,
        ProductDraft $body,
        ?ExpandPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPriceCustomerGroupAssignmentsPriceRcc0745c45eeda86e $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Product {
        return self::call(
            method: Methods::POST,
            uri: '/{projectKey}/products',
            path: new UriParams(['projectKey' => $projectKey]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $projectKey,
                    ],
                ],
            ],
            responses: [201 => Product::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function deleteByProjectKeyAndID(
        IDProjectKeyPathcad506d5 $path,
        ExpandPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPriceCustomerGroupAssignmentsPriceR78a8238fc4cd4216 $query,
        ?Connector $connector = null,
    ): Product {
        /** @var Product $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/products/{ID}',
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
     * @see GetByProjectKeyProductsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKeyAndID(
        IDProjectKeyPathcad506d5 $path,
        ?ExpandPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPriceCustomerGroupAssignmentsPriceRcc0745c45eeda86e $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Product {
        /** @var Product $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/products/{ID}',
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

    public static function headByProjectKeyAndID(
        IDProjectKeyPathcad506d5 $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/products/{ID}',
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
     * @see PostByProjectKeyProductsByIDResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKeyAndID(
        IDProjectKeyPathcad506d5 $path,
        ProductUpdate $body,
        ?ExpandPriceChannelPriceCountryPriceCurrencyPriceCustomerGroupPriceCustomerGroupAssignmentsPriceRcc0745c45eeda86e $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): Product {
        /** @var Product $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/products/{ID}',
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
