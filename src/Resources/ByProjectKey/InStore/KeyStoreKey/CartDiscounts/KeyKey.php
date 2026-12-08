<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\CartDiscounts;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/in-store/key={storeKey}/cart-discounts/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_orders:{projectKey}',
                    'manage_orders:{projectKey}:{storeKey}',
                    'manage_cart_discounts:{projectKey}',
                    'manage_cart_discounts:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Cart\\Discount',
    ];

    /**
     * Delete CartDiscount in Store by Key
     *
     * To delete a CartDiscount, specify the `manage_cart_discounts:{projectKey}:{storeKey}` scope for all Stores associated with the CartDiscount.
     *
     * Deleting a Cart Discount produces the [CartDiscountDeleted](ctp:api:type:CartDiscountDeletedMessage) Message.
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\Cart\Discount $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: $identifier, query: $query);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/in-store/key={storeKey}/cart-discounts/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_orders:{projectKey}',
                    'view_orders:{projectKey}:{storeKey}',
                    'view_cart_discounts:{projectKey}',
                    'view_cart_discounts:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Cart\\Discount',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get CartDiscount in Store by Key
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        /** @var \CommercetoolsSDK\DTOs\Cart\Discount $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/in-store/key={storeKey}/cart-discounts/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_orders:{projectKey}',
                    'view_orders:{projectKey}:{storeKey}',
                    'view_cart_discounts:{projectKey}',
                    'view_cart_discounts:{projectKey}:{storeKey}',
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
     * Check if CartDiscount exists in Store by Key
     *
     * Checks if a CartDiscount exists with the provided `key`. Returns a `200` status if the CartDiscount exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/in-store/key={storeKey}/cart-discounts/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_orders:{projectKey}',
                    'manage_orders:{projectKey}:{storeKey}',
                    'manage_cart_discounts:{projectKey}',
                    'manage_cart_discounts:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Cart\\Discount',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Cart\\DiscountUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update CartDiscount in Store by Key
     *
     * To update a CartDiscount, you must have permissions for all Stores the CartDiscount is associated with, except when [removing a Store](ctp:api:type:CartDiscountRemoveStoreAction).
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey $identifier, \CommercetoolsSDK\DTOs\Cart\DiscountUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\CartDiscounts\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        /** @var \CommercetoolsSDK\DTOs\Cart\Discount $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
