<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Products;

final class Search extends \CommercetoolsSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/products/search',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_published_products:{projectKey}',
                ],
            ],
        ],
        'errors' => [
            400 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            401 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            403 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            404 => null,
            500 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            502 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
            503 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            404 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            502 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
            503 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Product\\PagedSearch\\Response',
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Product\\Search\\Request',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Search Products
     *
     * If indexing is in progress or if Product Search is inactive, an [ObjectNotFound](ctp:api:type:ObjectNotFoundError) error is returned.
     * If inactive, you can [reactivate](/api/storefront-search-apis-overview#activate-the-product-search-api) it.
     */
    public function post(string $projectKey, \CommercetoolsSDK\DTOs\Product\Search\Request $body): \CommercetoolsSDK\DTOs\Product\PagedSearch\Response
    {
        /** @var \CommercetoolsSDK\DTOs\Product\PagedSearch\Response $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['projectKey' => $projectKey], body: $body);
        return $result;
    }
}
