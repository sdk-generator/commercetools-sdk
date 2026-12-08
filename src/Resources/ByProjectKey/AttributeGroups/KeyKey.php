<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\AttributeGroups;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/attribute-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_attribute_groups:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Attribute\\Group',
    ];

    /**
     * Delete AttributeGroup by Key
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AttributeGroups\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Attribute\Group
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\Attribute\Group $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: $identifier, query: $query);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/attribute-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_attribute_groups:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Attribute\\Group',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get AttributeGroup by Key
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AttributeGroups\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Attribute\Group
    {
        /** @var \CommercetoolsSDK\DTOs\Attribute\Group $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/attribute-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_attribute_groups:{projectKey}',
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
     * Check if AttributeGroup exists by Key
     *
     * Checks if an AttributeGroup exists with the provided `key`. Returns `200` status if the AttributeGroup exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\KeyKey $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/attribute-groups/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_attribute_groups:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Attribute\\Group',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Attribute\\GroupUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update AttributeGroup by Key
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\AttributeGroups\KeyKey $identifier, \CommercetoolsSDK\DTOs\Attribute\GroupUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AttributeGroups\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Attribute\Group
    {
        /** @var \CommercetoolsSDK\DTOs\Attribute\Group $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
