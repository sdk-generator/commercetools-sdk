<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\RecurrencePolicies;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/recurrence-policies/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_recurrence_policies:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\RecurrencePolicy',
    ];

    /**
     * Delete RecurrencePolicy by Key
     *
     * Deletes a Recurrence Policy in the Project.
     *
     * A Recurrence Policy can be deleted only if it is not referenced by any Embedded Price, Standalone Price, or (Custom) Line Item, otherwise a [ReferenceExists](ctp:api:type:ReferenceExistsError) error is returned.
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\RecurrencePolicies\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\RecurrencePolicies\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\RecurrencePolicy
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\RecurrencePolicy $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: $identifier, query: $query);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/recurrence-policies/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_recurrence_policies:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\RecurrencePolicy',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get RecurrencePolicy by Key
     *
     * Retrieves a Recurrence Policy with the provided `key`.
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\RecurrencePolicies\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\RecurrencePolicies\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\RecurrencePolicy
    {
        /** @var \CommercetoolsSDK\DTOs\RecurrencePolicy $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/recurrence-policies/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_recurrence_policies:{projectKey}',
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
     * Check if RecurrencePolicy exists by Key
     *
     * Checks if a Recurrence Policy exists with the provided `key`. Returns a `200` status if the Recurrence Policy exists, or a [NotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\RecurrencePolicies\KeyKey $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/recurrence-policies/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_recurrence_policies:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\RecurrencePolicy',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\RecurrencePolicy\\Update',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update RecurrencePolicy by Key
     *
     * Updates a Recurrence Policy using one or more [update actions](/api/projects/recurrence-policies#update-actions).
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\RecurrencePolicies\KeyKey $identifier, \CommercetoolsSDK\DTOs\RecurrencePolicy\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\RecurrencePolicies\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\RecurrencePolicy
    {
        /** @var \CommercetoolsSDK\DTOs\RecurrencePolicy $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
