<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\DiscountCodes;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/discount-codes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_discount_codes:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Discount\\Code',
    ];

    /**
     * Delete DiscountCode by Key
     *
     * Deleting a Discount Code produces the [DiscountCodeDeleted](ctp:api:type:DiscountCodeDeletedMessage) Message.
     *
     * Deprecated OAuth 2.0 Scope: `manage_orders:{projectKey}`
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountCodes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountCodes\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Discount\Code
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\Discount\Code $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: $identifier, query: $query);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/discount-codes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_discount_codes:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Discount\\Code',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get DiscountCode by Key
     *
     * Deprecated OAuth 2.0 Scope: `view_orders:{projectKey}`
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountCodes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountCodes\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Discount\Code
    {
        /** @var \CommercetoolsSDK\DTOs\Discount\Code $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/discount-codes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_discount_codes:{projectKey}',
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
     * Check if DiscountCode exists by Key
     *
     * Checks if a DiscountCode exists with the provided `key`. Returns a `200` status if the DiscountCode exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountCodes\KeyKey $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/discount-codes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_discount_codes:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Discount\\Code',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Discount\\CodeUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update DiscountCode by Key
     *
     * Deprecated OAuth 2.0 Scope: `manage_orders:{projectKey}`
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountCodes\KeyKey $identifier, \CommercetoolsSDK\DTOs\Discount\CodeUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountCodes\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Discount\Code
    {
        /** @var \CommercetoolsSDK\DTOs\Discount\Code $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
