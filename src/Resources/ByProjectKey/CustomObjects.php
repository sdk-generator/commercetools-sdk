<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey;

final class CustomObjects extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/custom-objects',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                    'view_orders:{projectKey}',
                    'view_customers:{projectKey}',
                    'view_key_value_documents:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Custom\\ObjectPagedQuery\\Response',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Query CustomObjects
     *
     * For performance reasons, it is highly advisable to query for Custom Objects in a container by using the `container` field in the `where` predicate.
     *
     * This endpoint is deprecated and replaced by the [Query CustomObjects in Container](ctp:api:endpoint:/{projectKey}/custom-objects/{container}:GET) endpoint.
     */
    public function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomObjects\Get $query = null): \CommercetoolsSDK\DTOs\Custom\ObjectPagedQuery\Response
    {
        /** @var \CommercetoolsSDK\DTOs\Custom\ObjectPagedQuery\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['projectKey' => $projectKey], query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/custom-objects',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                    'view_orders:{projectKey}',
                    'view_customers:{projectKey}',
                    'view_key_value_documents:{projectKey}',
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
     * Check if CustomObject exists by Query Predicate
     *
     * Checks if one or more CustomObjects exist for the provided query predicate. Returns a `200` status if any CustomObjects match the query predicate, or a `404` status otherwise.
     */
    public function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomObjects\Head $query = null): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: ['projectKey' => $projectKey], query: $query);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/custom-objects',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_products:{projectKey}',
                    'manage_orders:{projectKey}',
                    'manage_customers:{projectKey}',
                    'manage_key_value_documents:{projectKey}',
                ],
            ],
        ],
        'success' => [
            200,
            201,
        ],
        'responseTypes' => [
            200 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\CustomObject',
                'schemaNullable' => false,
            ],
            201 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\CustomObject',
                'schemaNullable' => false,
            ],
        ],
        'responseHeaders' => [
            201 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Custom\\ObjectDraft',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create or update CustomObject
     *
     * If an object with the given container/key exists, the object will be replaced with the new value and the version is incremented.
     * If the request contains a version and an object with the given container/key, then the version must match the version of the existing object. Concurrent updates to the same Custom Object returns a [ConcurrentModification](ctp:api:type:ConcurrentModificationError) error even if the version is not provided.
     *
     * Fields within `value` that have `null` values **are not saved**.
     */
    public function post(string $projectKey, \CommercetoolsSDK\DTOs\Custom\ObjectDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomObjects\Post $query = null): \CommercetoolsSDK\DTOs\CustomObject
    {
        /** @var \CommercetoolsSDK\DTOs\CustomObject $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['projectKey' => $projectKey], body: $body, query: $query);
        return $result;
    }

    private const array GET_BY_CONTAINER = [
        'method' => 'GET',
        'path' => '/{projectKey}/custom-objects/{container}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_products:{projectKey}',
                    'view_orders:{projectKey}',
                    'view_customers:{projectKey}',
                    'view_key_value_documents:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Custom\\ObjectPagedQuery\\Response',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Query CustomObjects
     */
    public function getByContainer(\CommercetoolsSDK\PathParams\ByProjectKey\CustomObjects\ByContainer $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\CustomObjects\ByContainer\Get $query = null): \CommercetoolsSDK\DTOs\Custom\ObjectPagedQuery\Response
    {
        /** @var \CommercetoolsSDK\DTOs\Custom\ObjectPagedQuery\Response $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_CONTAINER), path: $identifier, query: $query);
        return $result;
    }
}
