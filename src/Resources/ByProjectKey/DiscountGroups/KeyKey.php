<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\DiscountGroups;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/discount-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Discount\\Group',
    ];

    /**
     * Delete DiscountGroup by Key
     *
     * Deletes a DiscountGroup in the Project.
     * This request generates the [DiscountGroupDeleted](ctp:api:type:DiscountGroupDeletedMessage) Message.
     *
     * If the DiscountGroup is referenced by a CartDiscount, a [ReferenceExists](ctp:api:type:ReferenceExistsError) error is returned.
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountGroups\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Discount\Group
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\Discount\Group $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: $identifier, query: $query);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/discount-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Discount\\Group',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get DiscountGroup by Key
     *
     * Retrieves a DiscountGroup with the provided `key`.
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountGroups\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Discount\Group
    {
        /** @var \CommercetoolsSDK\DTOs\Discount\Group $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/discount-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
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
     * Check if DiscountGroup exists by Key
     *
     * Checks if a DiscountGroup exists with the provided `key`.
     * Returns a `200` status if a DiscountGroup exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\KeyKey $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/discount-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Discount\\Group',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Discount\\GroupUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update DiscountGroup by Key
     *
     * Updates a DiscountGroup in the Project using one or more [update actions](/api/projects/discount-groups#update-actions).
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\KeyKey $identifier, \CommercetoolsSDK\DTOs\Discount\GroupUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountGroups\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Discount\Group
    {
        /** @var \CommercetoolsSDK\DTOs\Discount\Group $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
