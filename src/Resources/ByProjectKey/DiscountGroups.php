<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey;

final class DiscountGroups extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/discount-groups',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_cart_discounts:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Discount\\GroupPagedQuery\\Response',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Query DiscountGroups
     *
     * Retrieves all DiscountGroups in the Project.
     */
    public function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountGroups\Get $query = null): \CommercetoolsSDK\DTOs\Discount\GroupPagedQuery\Response
    {
        /** @var \CommercetoolsSDK\DTOs\Discount\GroupPagedQuery\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['projectKey' => $projectKey], query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/discount-groups',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_cart_discounts:{projectKey}',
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
     * Check if DiscountGroup exists by Query Predicate
     *
     * Checks if one or more DiscountGroups exist for the provided query predicate.
     * Returns a `200` status if any DiscountGroups match the query predicate, or a `404` status otherwise.
     */
    public function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountGroups\Head $query = null): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: ['projectKey' => $projectKey], query: $query);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/discount-groups',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_cart_discounts:{projectKey}',
                ],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Discount\\Group',
        'responseHeaders' => [
            201 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Discount\\GroupDraft',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create DiscountGroup
     *
     * Creates a DiscountGroup in the Project.
     * This request generates the [DiscountGroupCreated](ctp:api:type:DiscountGroupCreatedMessage) Message.
     *
     * If the [limit](/api/limits#discount-groups) for active Discount Groups has been reached, a [MaxDiscountGroupsReached](ctp:api:type:MaxDiscountGroupsReachedError) error is returned.
     */
    public function post(string $projectKey, \CommercetoolsSDK\DTOs\Discount\GroupDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountGroups\Post $query = null): \CommercetoolsSDK\DTOs\Discount\Group
    {
        /** @var \CommercetoolsSDK\DTOs\Discount\Group $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['projectKey' => $projectKey], body: $body, query: $query);
        return $result;
    }

    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/discount-groups/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_cart_discounts:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Discount\\Group',
    ];

    /**
     * Delete DiscountGroup by ID
     *
     * Deletes a DiscountGroup in the Project.
     * This request generates the [DiscountGroupDeleted](ctp:api:type:DiscountGroupDeletedMessage) Message.
     *
     * If the DiscountGroup is referenced by a CartDiscount, a [ReferenceExists](ctp:api:type:ReferenceExistsError) error is returned.
     */
    public function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountGroups\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\Discount\Group
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\Discount\Group $result */
        $result = $this->executeInputs(self::operation(self::DELETE_BY_ID), path: $identifier, query: $query);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/{projectKey}/discount-groups/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_cart_discounts:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Discount\\Group',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get DiscountGroup by ID
     *
     * Retrieves a DiscountGroup with the provided `id`.
     */
    public function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountGroups\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Discount\Group
    {
        /** @var \CommercetoolsSDK\DTOs\Discount\Group $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD_BY_ID = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/discount-groups/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_cart_discounts:{projectKey}',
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
     * Check if DiscountGroup exists by ID
     *
     * Checks if a DiscountGroup exists with the provided `id`.
     * Returns a `200` status if a DiscountGroup exists, or a `404` status otherwise.
     */
    public function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\ByID $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD_BY_ID), path: $identifier);
        return;
    }

    private const array POST_BY_ID = [
        'method' => 'POST',
        'path' => '/{projectKey}/discount-groups/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_cart_discounts:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Discount\\Group',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Discount\\GroupUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update DiscountGroup by ID
     *
     * Updates a DiscountGroup in the Project using one or more [update actions](/api/projects/discount-groups#update-actions).
     */
    public function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\DiscountGroups\ByID $identifier, \CommercetoolsSDK\DTOs\Discount\GroupUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\DiscountGroups\ByID\Post $query = null): \CommercetoolsSDK\DTOs\Discount\Group
    {
        /** @var \CommercetoolsSDK\DTOs\Discount\Group $result */
        $result = $this->executeInputs(self::operation(self::POST_BY_ID), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
