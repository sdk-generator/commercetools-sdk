<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\BusinessUnits\Search;

final class IndexingStatus extends \CommercetoolsSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/{projectKey}/business-units/search/indexing-status',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_project_settings:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\BusinessUnit\\SearchIndexingStatus\\Response',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get indexing status of Business Unit Search
     *
     * Returns the indexing status of the Business Unit Search for a Project.
     */
    public function get(string $projectKey): \CommercetoolsSDK\DTOs\BusinessUnit\SearchIndexingStatus\Response
    {
        /** @var \CommercetoolsSDK\DTOs\BusinessUnit\SearchIndexingStatus\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['projectKey' => $projectKey]);
        return $result;
    }
}
