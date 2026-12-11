<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Me\BusinessUnits;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/me/business-units/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_business_units:{projectKey}',
                    'customer_id:{id}',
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
     * Get My Business Unit by Key
     *
     * Returns a Business Unit for a given `key`. Returns a `200` status if the Business Unit exists and the Customer has access to it, or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\Me\BusinessUnits\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\BusinessUnits\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        /** @var \CommercetoolsSDK\DTOs\BusinessUnit $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/me/business-units/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_business_units:{projectKey}',
                    'customer_id:{id}',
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
     * Check if My Business Unit exists by Key
     *
     * Checks if a BusinessUnit exists with the provided `key`. Returns a `200` status if the Business Unit exists and the Customer has access to it, or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\Me\BusinessUnits\KeyKey $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/me/business-units/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_business_units:{projectKey}',
                    'customer_id:{id}',
                ],
            ],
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
            'type' => '\\CommercetoolsSDK\\DTOs\\My\\BusinessUnitUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update My Business Unit by Key
     *
     * Updates a Business Unit for a given `key`. Returns a `200` status if the Business Unit exists and the Customer has access to it, or a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error otherwise.
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\Me\BusinessUnits\KeyKey $identifier, \CommercetoolsSDK\DTOs\My\BusinessUnitUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\BusinessUnits\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\BusinessUnit
    {
        /** @var \CommercetoolsSDK\DTOs\BusinessUnit $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
