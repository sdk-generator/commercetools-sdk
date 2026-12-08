<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\CustomerGroups;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/customer-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_customers:{projectKey}',
                    'manage_customer_groups:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Customer\\Group',
    ];

    /**
     * Delete CustomerGroup by Key
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\CustomerGroups\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomerGroups\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Customer\Group
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\Customer\Group $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: $identifier, query: $query);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/customer-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_customers:{projectKey}',
                    'view_customer_groups:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Customer\\Group',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get CustomerGroup by Key
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\CustomerGroups\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomerGroups\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Customer\Group
    {
        /** @var \CommercetoolsSDK\DTOs\Customer\Group $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/customer-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_customers:{projectKey}',
                    'view_customer_groups:{projectKey}',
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
     * Check if CustomerGroup exists by Key
     *
     * Checks if a CustomerGroup exists with the provided `key`. Returns a `200` status if the CustomerGroup exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\CustomerGroups\KeyKey $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/customer-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_customers:{projectKey}',
                    'manage_customer_groups:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Customer\\Group',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Customer\\GroupUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update CustomerGroup by Key
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\CustomerGroups\KeyKey $identifier, \CommercetoolsSDK\DTOs\Customer\GroupUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomerGroups\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Customer\Group
    {
        /** @var \CommercetoolsSDK\DTOs\Customer\Group $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
