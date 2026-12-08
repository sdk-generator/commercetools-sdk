<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\AssociateRoles;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/associate-roles/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_associate_roles:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\AssociateRole',
    ];

    /**
     * Delete AssociateRole by Key
     *
     * Deleting an AssociateRole generates the [AssociateRoleDeleted](ctp:api:type:AssociateRoleDeletedMessage) Message. An AssociateRole can only be deleted if it is not assigned to any [Associates](ctp:api:type:Associate).
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\AssociateRoles\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AssociateRoles\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\AssociateRole
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\AssociateRole $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: $identifier, query: $query);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/associate-roles/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_associate_roles:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\AssociateRole',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get AssociateRole by Key
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\AssociateRoles\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AssociateRoles\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\AssociateRole
    {
        /** @var \CommercetoolsSDK\DTOs\AssociateRole $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/associate-roles/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_associate_roles:{projectKey}',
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
     * Check if AssociateRole exists by Key
     *
     * Checks if an AssociateRole exists with the provided `key`. Returns a `200` status if the AssociateRole exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\AssociateRoles\KeyKey $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/associate-roles/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_associate_roles:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\AssociateRole',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\AssociateRole\\Update',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update AssociateRole by Key
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\AssociateRoles\KeyKey $identifier, \CommercetoolsSDK\DTOs\AssociateRole\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\AssociateRoles\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\AssociateRole
    {
        /** @var \CommercetoolsSDK\DTOs\AssociateRole $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
