<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/business-units/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_business_units:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\BusinessUnit',
    ];

    /**
     * Delete BusinessUnit by Key
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\BusinessUnits\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\BusinessUnit $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: $identifier, query: $query);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/business-units/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_business_units:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\BusinessUnit',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get BusinessUnit by Key
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\BusinessUnits\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        /** @var \CommercetoolsSDK\DTOs\BusinessUnit $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/business-units/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_business_units:{projectKey}',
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
     * Check if BusinessUnit exists by Key
     *
     * Checks if a BusinessUnit exists with the provided `key`. Returns a `200` status if the BusinessUnit exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\KeyKey $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/business-units/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_business_units:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\BusinessUnit',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\BusinessUnit\\Update',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update BusinessUnit by Key
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\KeyKey $identifier, \CommercetoolsSDK\DTOs\BusinessUnit\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\BusinessUnits\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        /** @var \CommercetoolsSDK\DTOs\BusinessUnit $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
