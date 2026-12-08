<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey;

final class CartDiscounts extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/cart-discounts',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_orders:{projectKey}',
                    'view_cart_discounts:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Cart\\DiscountPagedQuery\\Response',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Query CartDiscounts
     */
    public function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CartDiscounts\Get $query = null): \CommercetoolsSDK\DTOs\Cart\DiscountPagedQuery\Response
    {
        /** @var \CommercetoolsSDK\DTOs\Cart\DiscountPagedQuery\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['projectKey' => $projectKey], query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/cart-discounts',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_orders:{projectKey}',
                    'view_cart_discounts:{projectKey}',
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
     * Check if CartDiscount exists by Query Predicate
     *
     * Checks if one or more CartDiscounts exist for the provided query predicate. Returns a `200` status if any CartDiscounts match the query predicate, or a `404` status otherwise.
     */
    public function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CartDiscounts\Head $query = null): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: ['projectKey' => $projectKey], query: $query);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/cart-discounts',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_orders:{projectKey}',
                    'manage_cart_discounts:{projectKey}',
                ],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Cart\\Discount',
        'responseHeaders' => [
            201 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Cart\\DiscountDraft',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create CartDiscount
     *
     * Creating a Cart Discount produces the [CartDiscountCreated](ctp:api:type:CartDiscountCreatedMessage) Message.
     */
    public function post(string $projectKey, \CommercetoolsSDK\DTOs\Cart\DiscountDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CartDiscounts\Post $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        /** @var \CommercetoolsSDK\DTOs\Cart\Discount $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['projectKey' => $projectKey], body: $body, query: $query);
        return $result;
    }

    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/cart-discounts/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_orders:{projectKey}',
                    'manage_cart_discounts:{projectKey}',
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
     * Delete CartDiscount by ID
     *
     * Deleting a Cart Discount produces the [CartDiscountDeleted](ctp:api:type:CartDiscountDeletedMessage) Message.
     */
    public function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\CartDiscounts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CartDiscounts\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\Cart\Discount $result */
        $result = $this->executeInputs(self::operation(self::DELETE_BY_ID), path: $identifier, query: $query);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/{projectKey}/cart-discounts/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_orders:{projectKey}',
                    'view_cart_discounts:{projectKey}',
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
     * Get CartDiscount by ID
     */
    public function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\CartDiscounts\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CartDiscounts\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        /** @var \CommercetoolsSDK\DTOs\Cart\Discount $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD_BY_ID = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/cart-discounts/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_orders:{projectKey}',
                    'view_cart_discounts:{projectKey}',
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
     * Check if CartDiscount exists by ID
     *
     * Checks if a CartDiscount exists with the provided `id`. Returns a `200` status if the CartDiscount exists, or a `404` status otherwise.
     */
    public function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\CartDiscounts\ByID $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD_BY_ID), path: $identifier);
        return;
    }

    private const array POST_BY_ID = [
        'method' => 'POST',
        'path' => '/{projectKey}/cart-discounts/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_orders:{projectKey}',
                    'manage_cart_discounts:{projectKey}',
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
     * Update CartDiscount by ID
     */
    public function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\CartDiscounts\ByID $identifier, \CommercetoolsSDK\DTOs\Cart\DiscountUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CartDiscounts\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Cart\Discount
    {
        /** @var \CommercetoolsSDK\DTOs\Cart\Discount $result */
        $result = $this->executeInputs(self::operation(self::POST_BY_ID), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
