<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\InStore\KeyStoreKey;

final class Categories extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/in-store/key={storeKey}/categories',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                    'view_categories:{projectKey}',
                    'view_products:{projectKey}:{storeKey}',
                    'view_categories:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Category\\PagedQuery\\Response',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Query Categories in Store
     *
     * Retrieves [Categories](ctp:api:type:Category) that are either assigned to the specified [Store](ctp:api:type:Store) or global.
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Categories\Get $query = null): \CommercetoolsSDK\DTOs\Category\PagedQuery\Response
    {
        /** @var \CommercetoolsSDK\DTOs\Category\PagedQuery\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/in-store/key={storeKey}/categories',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                    'view_categories:{projectKey}',
                    'view_products:{projectKey}:{storeKey}',
                    'view_categories:{projectKey}:{storeKey}',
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
     * Check if Category exists in Store by Query Predicate
     *
     * Checks if one or more Categories exist in the [Store](ctp:api:type:Store) for the provided query predicate. Returns a `200` status if any Categories match the query predicate, or a `404` status otherwise.
     *
     * For global Categories, use the [Check if Category exists by Query Predicate](ctp:api:endpoint:/{projectKey}/categories:HEAD) endpoint.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Categories\Head $query = null): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier, query: $query);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/in-store/key={storeKey}/categories',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_products:{projectKey}',
                    'manage_categories:{projectKey}',
                    'manage_products:{projectKey}:{storeKey}',
                    'manage_categories:{projectKey}:{storeKey}',
                ],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Category',
        'responseHeaders' => [
            201 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Category\\Draft',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create Category in Store
     *
     * Creates a [Category](ctp:api:type:Category) in the specified [Store](ctp:api:type:Store).
     *
     * For global Categories, use the [Create Category](ctp:api:endpoint:/{projectKey}/categories:POST) endpoint.
     *
     * Creating a Category with a `parent` locks that parent Category. For details, see [Category tree locking](/api/product-catalog-apis-overview#category-tree-locking).
     *
     * Creating a Category produces the [CategoryCreated](ctp:api:type:CategoryCreatedMessage) Message.
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories $identifier, \CommercetoolsSDK\DTOs\Category\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Categories\Post $query = null): \CommercetoolsSDK\DTOs\Category
    {
        /** @var \CommercetoolsSDK\DTOs\Category $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }

    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/in-store/key={storeKey}/categories/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_products:{projectKey}',
                    'manage_categories:{projectKey}',
                    'manage_products:{projectKey}:{storeKey}',
                    'manage_categories:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Category',
    ];

    /**
     * Delete Category in Store by ID
     *
     * Deletes a [Category](ctp:api:type:Category) by its `id` in the specified [Store](ctp:api:type:Store).
     *
     * To delete a global Category, use the [Delete Category by ID](ctp:api:endpoint:/{projectKey}/categories/{id}:DELETE) endpoint.
     *
     * If you do not have permissions for a Store the Category is assigned to, an [Unauthorized](ctp:api:type:UnauthorizedError) error is returned.
     *
     * If the Category does not exist in the Store, a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Categories\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Category
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\Category $result */
        $result = $this->executeInputs(self::operation(self::DELETE_BY_ID), path: $identifier, query: $query);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/{projectKey}/in-store/key={storeKey}/categories/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                    'view_categories:{projectKey}',
                    'view_products:{projectKey}:{storeKey}',
                    'view_categories:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Category',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get Category in Store by ID
     *
     * Retrieves a [Category](ctp:api:type:Category) by its `id` if it is assigned to the specified [Store](ctp:api:type:Store) or is global.
     *
     * For global Categories, use the [Get Category by ID](ctp:api:endpoint:/{projectKey}/categories/{id}:GET) endpoint.
     *
     * If the Category does not exist in the Store, a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Categories\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Category
    {
        /** @var \CommercetoolsSDK\DTOs\Category $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD_BY_ID = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/in-store/key={storeKey}/categories/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                    'view_categories:{projectKey}',
                    'view_products:{projectKey}:{storeKey}',
                    'view_categories:{projectKey}:{storeKey}',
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
     * Check if Category exists in Store by ID
     *
     * Checks if a Category exists with the provided `id` in the specified [Store](ctp:api:type:Store). Returns a `200` status if the Category exists in the Store or is global, or a `404` status otherwise.
     *
     * For global Categories, use the [Check if Category exists by ID](ctp:api:endpoint:/{projectKey}/categories/{id}:HEAD) endpoint.
     */
    public function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories\ByID $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD_BY_ID), path: $identifier);
        return;
    }

    private const array POST_BY_ID = [
        'method' => 'POST',
        'path' => '/{projectKey}/in-store/key={storeKey}/categories/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_products:{projectKey}',
                    'manage_categories:{projectKey}',
                    'manage_products:{projectKey}:{storeKey}',
                    'manage_categories:{projectKey}:{storeKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Category',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Category\\Update',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update Category in Store by ID
     *
     * Updates a [Category](ctp:api:type:Category) by its `id` in the specified [Store](ctp:api:type:Store).
     *
     * To update a global Category, use the [Update Category by ID](ctp:api:endpoint:/{projectKey}/categories/{id}:POST) endpoint.
     *
     * If the Category does not exist in the Store, a [ResourceNotFound](ctp:api:type:ResourceNotFoundError) error is returned.
     */
    public function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Categories\ByID $identifier, \CommercetoolsSDK\DTOs\Category\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\InStore\KeyStoreKey\Categories\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Category
    {
        /** @var \CommercetoolsSDK\DTOs\Category $result */
        $result = $this->executeInputs(self::operation(self::POST_BY_ID), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
