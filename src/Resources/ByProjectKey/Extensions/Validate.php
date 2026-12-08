<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Extensions;

final class Validate extends \CommercetoolsSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/extensions/validate',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_extensions:{projectKey}',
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
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Extension\\Draft',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Validate Extension
     *
     * Checks an [ExtensionDraft](ctp:api:type:ExtensionDraft) without creating an [Extension](ctp:api:type:Extension). Returns a `200` status if the draft is valid, or the same `400` errors as [Create Extension](ctp:api:endpoint:/{projectKey}/extensions:POST) otherwise.
     *
     * Checks that depend on the Extensions already in the Project are skipped, so a draft that passes can still be rejected by Create Extension:
     *
     * - the maximum number of Extensions in a Project
     * - uniqueness of the `key`
     * - that the Extensions in `dependencies` exist and are triggered by the same resource types and actions, and the depth and cycles of the resulting chain
     */
    public function post(string $projectKey, \CommercetoolsSDK\DTOs\Extension\Draft $body): void
    {
        $this->executeInputs(self::operation(self::POST), path: ['projectKey' => $projectKey], body: $body);
        return;
    }
}
