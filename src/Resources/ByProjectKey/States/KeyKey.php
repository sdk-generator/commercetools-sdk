<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\States;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/states/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_states:{projectKey}',
                ],
            ],
        ],
        'errorResponses' => [
            409 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\State',
    ];

    /**
     * Delete State by Key
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\States\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\States\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\State
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\State $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: $identifier, query: $query);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/states/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_states:{projectKey}',
                ],
            ],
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\State',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get State by Key
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\States\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\States\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\State
    {
        /** @var \CommercetoolsSDK\DTOs\State $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/states/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_states:{projectKey}',
                ],
            ],
        ],
        'errorResponses' => [
            404 => [
                'type' => null,
                'schemaNullable' => false,
            ],
        ],
    ];

    /**
     * Check if State exists by Key
     *
     * Checks if a State exists with the provided `key`. Returns a `200` status if the State exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\States\KeyKey $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/states/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_states:{projectKey}',
                ],
            ],
        ],
        'errorResponses' => [
            409 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Error\\Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\State',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\State\\Update',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update State by Key
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\States\KeyKey $identifier, \CommercetoolsSDK\DTOs\State\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\States\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\State
    {
        /** @var \CommercetoolsSDK\DTOs\State $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
