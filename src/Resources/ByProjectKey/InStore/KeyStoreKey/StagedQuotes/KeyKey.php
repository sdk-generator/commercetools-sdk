<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\StagedQuotes;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/in-store/key={storeKey}/staged-quotes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_staged_quotes:{projectKey}',
                    'manage_staged_quotes:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\StagedQuote',
    ];

    /**
     * Delete StagedQuote in Store by Key
     *
     * Deletes a StagedQuote in a [Store](ctp:api:type:Store).
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\StagedQuote $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: $identifier, query: $query);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/in-store/key={storeKey}/staged-quotes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_staged_quotes:{projectKey}',
                    'view_staged_quotes:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\StagedQuote',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get StagedQuote in Store by Key
     *
     * Retrieves a StagedQuote with the provided `key` in a [Store](ctp:api:type:Store).
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        /** @var \CommercetoolsSDK\DTOs\StagedQuote $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/in-store/key={storeKey}/staged-quotes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_staged_quotes:{projectKey}',
                    'view_staged_quotes:{projectKey}:{storeKey}',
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
     * Check if StagedQuote exists in Store by Key
     *
     * Checks if a StagedQuote exists with the provided `key` in a [Store](ctp:api:type:Store). Returns a `200` status if the StagedQuote exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/in-store/key={storeKey}/staged-quotes/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_staged_quotes:{projectKey}',
                    'manage_staged_quotes:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\StagedQuote',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\StagedQuoteUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update StagedQuote in Store by Key
     *
     * Updates a StagedQuote in a [Store](ctp:api:type:Store).
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey $identifier, \CommercetoolsSDK\DTOs\StagedQuoteUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\StagedQuotes\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\StagedQuote
    {
        /** @var \CommercetoolsSDK\DTOs\StagedQuote $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
