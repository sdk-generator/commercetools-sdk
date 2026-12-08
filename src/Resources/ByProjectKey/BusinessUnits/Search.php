<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits;

final class Search extends \CommercetoolsSDK\Client
{
    private const array HEAD = [
        'method' => 'HEAD',
        'path' => '/{projectKey}/business-units/search',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_business_units:{projectKey}',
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
     * Check if Business Unit Search index exists
     *
     * Checks whether a search index of Business Units exists for a Project.
     * Returns a `200 OK` if an index exists; otherwise, returns a `409 Conflict`.
     */
    public function head(string $projectKey): void
    {
        $this->executeInputs(self::operation(self::HEAD), path: ['projectKey' => $projectKey]);
        return;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/business-units/search',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_business_units:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\BusinessUnit\\PagedSearch\\Response',
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\BusinessUnit\\Search\\Request',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Search Business Units
     *
     * If the initial indexing is in progress or the feature is inactive, A [SearchNotReady](ctp:api:type:SearchNotReadyError) error is returned. If inactive, you can [reactivate](/api/projects/business-unit-search#reactivate) it.
     */
    public function post(string $projectKey, \CommercetoolsSDK\DTOs\BusinessUnit\Search\Request $body): \CommercetoolsSDK\DTOs\BusinessUnit\PagedSearch\Response
    {
        /** @var \CommercetoolsSDK\DTOs\BusinessUnit\PagedSearch\Response $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['projectKey' => $projectKey], body: $body);
        return $result;
    }
}
