<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{ErrorResponse, TaxCategory, TaxCategoryUpdate};
use \CommercetoolsSDK\Headers\{
    GetByProjectKeyTaxCategoriesKeyKeyResponse200Headers, PostByProjectKeyTaxCategoriesKeyKeyResponse200Headers
};
use \CommercetoolsSDK\Path\KeyProjectKeyPath98669ffa;
use \CommercetoolsSDK\Query\{ExpandQuery5747c32a, ExpandVersionQuery604d1d34};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TaxCategoriesKeyKeyApi extends CommercetoolsSDK
{
    public static function deleteByProjectKey(
        KeyProjectKeyPath98669ffa $path,
        ExpandVersionQuery604d1d34 $query,
        ?Connector $connector = null,
    ): TaxCategory {
        /** @var TaxCategory $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/{projectKey}/tax-categories/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $path->projectKey,
                        'manage_tax_categories:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => TaxCategory::class, 409 => ErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetByProjectKeyTaxCategoriesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByProjectKey(
        KeyProjectKeyPath98669ffa $path,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): TaxCategory {
        /** @var TaxCategory $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/{projectKey}/tax-categories/key={key}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                        'view_tax_categories:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => TaxCategory::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => null, 500 => ErrorResponse::class, 502 => ErrorResponse::class, 503 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function headByProjectKey(
        KeyProjectKeyPath98669ffa $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/{projectKey}/tax-categories/key={key}',
            path: $path,
            requirements: [
                [
                    'oauth_2_0' => [
                        'view_products:' . $path->projectKey,
                        'view_tax_categories:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => null, 404 => null],
            connector: self::connection($connector),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostByProjectKeyTaxCategoriesKeyKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByProjectKey(
        KeyProjectKeyPath98669ffa $path,
        TaxCategoryUpdate $body,
        ?ExpandQuery5747c32a $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): TaxCategory {
        /** @var TaxCategory $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/tax-categories/key={key}',
            path: $path,
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_products:' . $path->projectKey,
                        'manage_tax_categories:' . $path->projectKey,
                    ],
                ],
            ],
            responses: [200 => TaxCategory::class, 409 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
