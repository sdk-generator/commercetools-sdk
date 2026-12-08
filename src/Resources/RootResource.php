<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources;

final class RootResource extends \CommercetoolsSDK\Client
{
    private const array GET_BY_PROJECT_KEY = [
        'method' => 'GET',
        'path' => '/{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Project',
        'responseHeaders' => [
            200 => [
                'X-DEPRECATION-NOTICE' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Get Project
     */
    public function getByProjectKey(string $projectKey): \CommercetoolsSDK\DTOs\Project
    {
        /** @var \CommercetoolsSDK\DTOs\Project $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_PROJECT_KEY), path: ['projectKey' => $projectKey]);
        return $result;
    }

    private const array HEAD_BY_PROJECT_KEY = [
        'method' => 'HEAD',
        'path' => '/{projectKey}',
        'security' => [
            [
                'oauth_2_0' => [
                    'view_project_settings:{projectKey}',
                ],
            ],
        ],
    ];

    /**
     * Check if Project exists
     *
     * Checks if a Project exists for a given `projectKey`. Returns a `200` status if the Project exists, or a `404` status otherwise.
     */
    public function headByProjectKey(string $projectKey): void
    {
        $this->executeInputs(self::operation(self::HEAD_BY_PROJECT_KEY), path: ['projectKey' => $projectKey]);
        return;
    }

    private const array POST_BY_PROJECT_KEY = [
        'method' => 'POST',
        'path' => '/{projectKey}',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_project_settings:{projectKey}',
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
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Project',
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Project\\Update',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Update Project
     */
    public function postByProjectKey(string $projectKey, \CommercetoolsSDK\DTOs\Project\Update $body): \CommercetoolsSDK\DTOs\Project
    {
        /** @var \CommercetoolsSDK\DTOs\Project $result */
        $result = $this->executeInputs(self::operation(self::POST_BY_PROJECT_KEY), path: ['projectKey' => $projectKey], body: $body);
        return $result;
    }
}
