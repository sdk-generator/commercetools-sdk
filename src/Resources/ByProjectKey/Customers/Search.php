<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Customers;

final class Search extends \CommercetoolsSDK\Client
{
    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/customers/search',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_customers:{projectKey}',
                ],
            ],
        ],
        'errors' => [
            400 => null,
            401 => null,
            403 => null,
            404 => null,
            409 => null,
            500 => null,
            502 => null,
            503 => null,
        ],
        'errorResponses' => [
            400 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            401 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            403 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            404 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            409 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            500 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            502 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            503 => [
                'type' => null,
                'schemaNullable' => false,
            ],
        ],
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Check if Customer Search index exists
     *
     * Checks whether a search index of Customers exists for a Project.
     * Returns a `200 OK` if an index exists; otherwise, returns a `409 Conflict`.
     */
    public function head(string $projectKey): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: ['projectKey' => $projectKey]);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/customers/search',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_customers:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Customer\\PagedSearch\\Response',
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Customer\\Search\\Request',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Search Customers
     *
     * If the initial indexing is in progress or the feature is inactive, a [SearchNotReady](ctp:api:type:SearchNotReadyError) error is returned.
     * If inactive, you can [reactivate](/api/customers-apis-overview#reactivate) it.
     */
    public function post(string $projectKey, \CommercetoolsSDK\DTOs\Customer\Search\Request $body): \CommercetoolsSDK\DTOs\Customer\PagedSearch\Response
    {
        /** @var \CommercetoolsSDK\DTOs\Customer\PagedSearch\Response $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['projectKey' => $projectKey], body: $body);
        return $result;
    }
}
