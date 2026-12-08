<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey;

final class Messages extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/messages',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_messages:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Message\\PagedQuery\\Response',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Query Messages
     *
     * Deprecated OAuth 2.0 Scope: `view_orders:{projectKey}`
     */
    public function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Messages\Get $query = null): \CommercetoolsSDK\DTOs\Message\PagedQuery\Response
    {
        /** @var \CommercetoolsSDK\DTOs\Message\PagedQuery\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['projectKey' => $projectKey], query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/messages',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_messages:{projectKey}',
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
     * Check if Message exists by Query Predicate
     *
     * Checks if one or more Messages exist for the provided query predicate. Returns a `200` status if any Messages match the query predicate, or a `404` status otherwise.
     */
    public function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Messages\Head $query = null): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: ['projectKey' => $projectKey], query: $query);
        return;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/{projectKey}/messages/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_messages:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Message',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get Message by ID
     *
     * Deprecated OAuth 2.0 Scope: `view_orders:{projectKey}`
     */
    public function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Messages\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Messages\ByID\Get $query = null): \CommercetoolsSDK\DTOs\Message
    {
        /** @var \CommercetoolsSDK\DTOs\Message $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD_BY_ID = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/messages/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_messages:{projectKey}',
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
     * Check if Message exists by ID
     *
     * Checks if a Message exists with the provided `id`. Returns a `200` status if the Message exists, or a `404` status otherwise.
     */
    public function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Messages\ByID $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD_BY_ID), path: $identifier);
        return;
    }
}
