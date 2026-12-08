<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey\ShoppingLists;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/in-store/key={storeKey}/shopping-lists/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_shopping_lists:{projectKey}',
                    'manage_shopping_lists:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\ShoppingList',
    ];

    /**
     * Delete ShoppingList in Store by Key
     *
     * Deletes a ShoppingList in a [Store](ctp:api:type:Store).
     * If a ShoppingList exists in a Project but does _not_ have the `store` field, or the `store` field references a different Store,
     * the [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\ShoppingList $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: $identifier, query: $query);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/in-store/key={storeKey}/shopping-lists/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_shopping_lists:{projectKey}',
                    'view_shopping_lists:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\ShoppingList',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get ShoppingList in Store by Key
     *
     * Retrieves a ShoppingList with the provided `key` in a [Store](ctp:api:type:Store).
     * If a ShoppingList exists in a Project but does _not_ have the `store` field, or the `store` field references a different Store,
     * the [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        /** @var \CommercetoolsSDK\DTOs\ShoppingList $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/in-store/key={storeKey}/shopping-lists/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_shopping_lists:{projectKey}',
                    'view_shopping_lists:{projectKey}:{storeKey}',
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
     * Check if ShoppingList exists in Store by Key
     *
     * Checks if a ShoppingList exists with the provided `key` in a [Store](ctp:api:type:Store). Returns a `200` status if the ShoppingList exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/in-store/key={storeKey}/shopping-lists/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_shopping_lists:{projectKey}',
                    'manage_shopping_lists:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\ShoppingList',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\ShoppingList\\Update',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update ShoppingList in Store by Key
     *
     * Updates a ShoppingList in a [Store](ctp:api:type:Store) using one or more [update actions](/api/projects/shoppingLists#update-actions).
     * If a ShoppingList exists in a Project but does _not_ have the `store` field, or the `store` field references a different Store,
     * the [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey $identifier, \CommercetoolsSDK\DTOs\ShoppingList\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\ShoppingLists\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\ShoppingList
    {
        /** @var \CommercetoolsSDK\DTOs\ShoppingList $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
