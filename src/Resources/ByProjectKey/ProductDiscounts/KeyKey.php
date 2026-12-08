<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\ProductDiscounts;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/product-discounts/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_product_discounts:{projectKey}',
                    'manage_products:{projectKey}',
                ],
            ],
        ],
        'errors' => [
            409 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
        ],
        'errorResponses' => [
            409 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Product\\Discount',
    ];

    /**
     * Delete ProductDiscount by Key
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\ProductDiscounts\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductDiscounts\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Product\Discount
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\Product\Discount $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: $identifier, query: $query);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/product-discounts/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_product_discounts:{projectKey}',
                    'view_products:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Product\\Discount',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get ProductDiscount by Key
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\ProductDiscounts\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductDiscounts\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Product\Discount
    {
        /** @var \CommercetoolsSDK\DTOs\Product\Discount $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/product-discounts/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_product_discounts:{projectKey}',
                    'view_products:{projectKey}',
                ],
            ],
        ],
        'errors' => [
            404 => null,
        ],
        'errorResponses' => [
            404 => [
                'type' => null,
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * Check if ProductDiscount exists by Key
     *
     * Checks if a ProductDiscount exists with the provided `key`. Returns a `200` status if the ProductDiscount exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\ProductDiscounts\KeyKey $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/product-discounts/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_product_discounts:{projectKey}',
                    'manage_products:{projectKey}',
                ],
            ],
        ],
        'errors' => [
            409 => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
        ],
        'errorResponses' => [
            409 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Product\\Discount',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Product\\DiscountUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update ProductDiscount by Key
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\ProductDiscounts\KeyKey $identifier, \CommercetoolsSDK\DTOs\Product\DiscountUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\ProductDiscounts\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Product\Discount
    {
        /** @var \CommercetoolsSDK\DTOs\Product\Discount $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
