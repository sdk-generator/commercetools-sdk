<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Me;

final class Payments extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/me/payments',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_payments:{projectKey}',
                    'customer_id:{id}',
                    'anonymous_id:{id}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\My\\PaymentPagedQuery\\Response',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Query My Payments
     *
     * Retrieves [Payments](/projects/me-payments#mypayment) for the authenticated Customer or anonymous user.
     */
    public function get(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Payments\Get $query = null): \CommercetoolsSDK\DTOs\My\PaymentPagedQuery\Response
    {
        /** @var \CommercetoolsSDK\DTOs\My\PaymentPagedQuery\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['projectKey' => $projectKey], query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/me/payments',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_payments:{projectKey}',
                    'customer_id:{id}',
                    'anonymous_id:{id}',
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
     * Check if My Payment exists by Query Predicate
     *
     * Checks if one or more [Payments](/projects/me-payments#mypayment) exist for the provided query predicate for the authenticated Customer or anonymous user. Returns a `200` status if any Payments match the query predicate, or a `404` status otherwise.
     */
    public function head(string $projectKey, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Payments\Head $query = null): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: ['projectKey' => $projectKey], query: $query);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/me/payments',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_payments:{projectKey}',
                    'customer_id:{id}',
                    'anonymous_id:{id}',
                ],
            ],
        ],
        'success' => [
            201,
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\My\\Payment',
        'responseHeaders' => [
            201 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\My\\PaymentDraft',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create My Payment
     *
     * Creates a Payment for the authenticated Customer or anonymous user.
     * Creating a Payment produces the [PaymentCreated](ctp:api:type:PaymentCreatedMessage) Message.
     */
    public function post(string $projectKey, \CommercetoolsSDK\DTOs\My\PaymentDraft $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Payments\Post $query = null): \CommercetoolsSDK\DTOs\My\Payment
    {
        /** @var \CommercetoolsSDK\DTOs\My\Payment $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['projectKey' => $projectKey], body: $body, query: $query);
        return $result;
    }

    private const array DELETE_BY_ID = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/me/payments/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_payments:{projectKey}',
                    'customer_id:{id}',
                    'anonymous_id:{id}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\My\\Payment',
    ];

    /**
     * Delete My Payment by ID
     *
     * Deletes a Payment with the provided `id` for the authenticated Customer or anonymous user.
     * You can only delete a Payment if it has no [Transactions](ctp:api:type:Transaction).
     */
    public function deleteByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Payments\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Payments\ByID\Delete $query = null): \CommercetoolsSDK\DTOs\My\Payment
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\My\Payment $result */
        $result = $this->executeInputs(self::operation(self::DELETE_BY_ID), path: $identifier, query: $query);
        return $result;
    }

    private const array GET_BY_ID = [
        'method' => 'GET',
        'path' => '/{projectKey}/me/payments/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_payments:{projectKey}',
                    'customer_id:{id}',
                    'anonymous_id:{id}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\My\\Payment',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get My Payment by ID
     *
     * Retrieves a Payment with the provided `id` for the authenticated Customer or anonymous user.
     */
    public function getByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Payments\ByID $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Payments\ByID\Get $query = null): \CommercetoolsSDK\DTOs\My\Payment
    {
        /** @var \CommercetoolsSDK\DTOs\My\Payment $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_ID), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD_BY_ID = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/me/payments/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_payments:{projectKey}',
                    'customer_id:{id}',
                    'anonymous_id:{id}',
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
     * Check if My Payment exists by ID
     *
     * Checks if a Payment exists with the provided `id` for the authenticated Customer or anonymous user. Returns a `200` status if the Payment exists, or a `404` status otherwise.
     */
    public function headByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Payments\ByID $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD_BY_ID), path: $identifier);
        return;
    }

    private const array POST_BY_ID = [
        'method' => 'POST',
        'path' => '/{projectKey}/me/payments/{ID}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_my_payments:{projectKey}',
                    'customer_id:{id}',
                    'anonymous_id:{id}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\My\\Payment',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\My\\PaymentUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update My Payment by ID
     *
     * Updates a Payment for the authenticated Customer or anonymous user using one or more [update actions](/api/projects/me-payments#update-actions).
     * You can only update a Payment if it has no [Transactions](ctp:api:type:Transaction).
     */
    public function postByID(\CommercetoolsSDK\PathParams\ByProjectKey\Me\Payments\ByID $identifier, \CommercetoolsSDK\DTOs\My\PaymentUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Me\Payments\ByID\Post $query = null): \CommercetoolsSDK\DTOs\My\Payment
    {
        /** @var \CommercetoolsSDK\DTOs\My\Payment $result */
        $result = $this->executeInputs(self::operation(self::POST_BY_ID), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
