<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey;

final class Inventory extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/inventory',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\InventoryPagedQueryResponse',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Query InventoryEntries
     */
    public function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Inventory\Get $query = null): \CommercetoolsSDK\DTOs\InventoryPagedQueryResponse
    {
        /** @var \CommercetoolsSDK\DTOs\InventoryPagedQueryResponse $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['projectKey' => $projectKey], query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/inventory',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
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
     * Check if InventoryEntry exists by Query Predicate
     *
     * Checks if one or more InventoryEntries exist for the provided query predicate. Returns a `200` status if any Inventory Entries match the Query Predicate, or a `404` status otherwise.
     */
    public function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Inventory\Head $query = null): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: ['projectKey' => $projectKey], query: $query);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/inventory',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_products:{projectKey}',
                ],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\InventoryEntry',
        'responseHeaders' => [
            201 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\InventoryEntry\\Draft',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create InventoryEntry
     *
     * Creates an InventoryEntry in the Project. Only one InventoryEntry can be created for a combination of a SKU and a supply channel.
     *
     * If quantity limits are provided, existing Line Items that reference a Product Variant with an SKU that matches the Inventory Entry can be affected. For more information, see [Quantity limits](/api/inventory-apis-overview#quantity-limits).
     *
     * Produces the [InventoryEntryCreated](ctp:api:type:InventoryEntryCreatedMessage) Message.
     */
    public function post(string $projectKey, \CommercetoolsSDK\DTOs\InventoryEntry\Draft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Inventory\Post $query = null): \CommercetoolsSDK\DTOs\InventoryEntry
    {
        /** @var \CommercetoolsSDK\DTOs\InventoryEntry $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['projectKey' => $projectKey], body: $body, query: $query);
        return $result;
    }

    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/inventory/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_products:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\InventoryEntry',
    ];

    /**
     * Delete InventoryEntry by ID
     *
     * Produces the [InventoryEntryDeleted](ctp:api:type:InventoryEntryDeletedMessage) Message.
     */
    public function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Inventory\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\InventoryEntry
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\InventoryEntry $result */
        $result = $this->executeInputs(self::operation(self::DELETE_BY_ID), path: $identifier, query: $query);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/{projectKey}/inventory/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\InventoryEntry',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get InventoryEntry by ID
     */
    public function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Inventory\ByID\Get $query = null): \CommercetoolsSDK\DTOs\InventoryEntry
    {
        /** @var \CommercetoolsSDK\DTOs\InventoryEntry $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD_BY_ID = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/inventory/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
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
     * Check if InventoryEntry exists by ID
     *
     * Checks if an InventoryEntry exists with the provided `id`. Returns a `200` status if the InventoryEntry exists, or a `404` status otherwise.
     */
    public function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\ByID $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD_BY_ID), path: $identifier);
        return;
    }

    private const array POST_BY_ID = [
        'method' => 'POST',
        'path' => '/{projectKey}/inventory/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_products:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\InventoryEntry',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\InventoryEntry\\Update',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update InventoryEntry by ID
     */
    public function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Inventory\ByID $identifier, \CommercetoolsSDK\DTOs\InventoryEntry\Update $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Inventory\ByID\Post $query = null): \CommercetoolsSDK\DTOs\InventoryEntry
    {
        /** @var \CommercetoolsSDK\DTOs\InventoryEntry $result */
        $result = $this->executeInputs(self::operation(self::POST_BY_ID), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
