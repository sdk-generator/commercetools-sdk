<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Orders\Edits;

final class KeyKey extends \CommercetoolsSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/{projectKey}/orders/edits/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_order_edits:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Order\\Edit',
    ];

    /**
     * Delete OrderEdit by Key
     *
     * Deletes an OrderEdit in the Project.
     */
    public function delete(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\Edits\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Orders\Edits\KeyKey\Delete $query = null): \CommercetoolsSDK\DTOs\Order\Edit
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \CommercetoolsSDK\DTOs\Order\Edit $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: $identifier, query: $query);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/orders/edits/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_order_edits:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Order\\Edit',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get OrderEdit by Key
     *
     * Retrieves an OrderEdit with the provided `key`.
     */
    public function get(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\Edits\KeyKey $identifier, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Orders\Edits\KeyKey\Get $query = null): \CommercetoolsSDK\DTOs\Order\Edit
    {
        /** @var \CommercetoolsSDK\DTOs\Order\Edit $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier, query: $query);
        return $result;
    }

    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/orders/edits/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_order_edits:{projectKey}',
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
     * Check if OrderEdit exists by Key
     *
     * Checks if an OrderEdit exists with the provided `key`. Returns a `200` status if the OrderEdit exists, or a `404` status otherwise.
     */
    public function head(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\Edits\KeyKey $identifier): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: $identifier);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/orders/edits/key={key}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_order_edits:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Order\\Edit',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Order\\EditUpdate',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update OrderEdit by Key
     *
     * Updates an OrderEdit in the Project using one or more [update actions](/api/projects/order-edits#update-actions).
     */
    public function post(\CommercetoolsSDK\PathParams\ByProjectKey\Orders\Edits\KeyKey $identifier, \CommercetoolsSDK\DTOs\Order\EditUpdate $body, ?\CommercetoolsSDK\Params\Query\ByProjectKey\Orders\Edits\KeyKey\Post $query = null): \CommercetoolsSDK\DTOs\Order\Edit
    {
        /** @var \CommercetoolsSDK\DTOs\Order\Edit $result */
        $result = $this->executeInputs(self::operation(self::POST), path: $identifier, body: $body, query: $query);
        return $result;
    }
}
