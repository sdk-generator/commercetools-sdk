<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\TaxCategories;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/tax-categories/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_products:{projectKey}',
                    'manage_tax_categories:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\TaxCategory',
    ];

    /**
     * Delete TaxCategory by Key
     *
     * If the TaxCategory is referenced by a resource, a [ReferenceExists](ctp:api:type:ReferenceExistsError) error is returned.
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\TaxCategories\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\TaxCategories\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\TaxCategory
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\TaxCategory $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: $identifier, query: $query);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/tax-categories/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                    'view_tax_categories:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\TaxCategory',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get TaxCategory by Key
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\TaxCategories\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\TaxCategories\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\TaxCategory
    {
        /** @var \CommercetoolsSDK\DTOs\TaxCategory $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/tax-categories/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                    'view_tax_categories:{projectKey}',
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
     * Check if TaxCategory exists by Key
     *
     * Checks if a TaxCategory exists with the provided `key`. Returns a `200` status if the Tax Category exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\TaxCategories\KeyKey $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/tax-categories/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_products:{projectKey}',
                    'manage_tax_categories:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\TaxCategory',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\TaxCategory\\Update',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update TaxCategory by Key
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\TaxCategories\KeyKey $identifier, \CommercetoolsSDK\DTOs\TaxCategory\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\TaxCategories\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\TaxCategory
    {
        /** @var \CommercetoolsSDK\DTOs\TaxCategory $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
