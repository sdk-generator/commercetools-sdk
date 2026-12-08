<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Resources\ByProjectKey\Agents\Intake\V1;

final class Responses extends \CommercetoolsSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/{projectKey}/agents/intake/v1/responses',
        'security' => [
            [
                'oauth_2_0' => [
                    'manage_intake_agent:{projectKey}',
                ],
            ],
        ],
        'success' => [
            201,
        ],
        'errors' => [
            400 => '\\CommercetoolsSDK\\DTOs\\Agent\\ResponsesError\\Response',
            401 => '\\CommercetoolsSDK\\DTOs\\AuthErrorResponse',
            403 => '\\CommercetoolsSDK\\DTOs\\AuthErrorResponse',
            409 => '\\CommercetoolsSDK\\DTOs\\Agent\\ResponsesError\\Response',
            413 => '\\CommercetoolsSDK\\DTOs\\Agent\\ResponsesError\\Response',
            500 => '\\CommercetoolsSDK\\DTOs\\Agent\\ResponsesError\\Response',
            502 => '\\CommercetoolsSDK\\DTOs\\Agent\\ResponsesError\\Response',
            503 => '\\CommercetoolsSDK\\DTOs\\Agent\\ResponsesError\\Response',
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Agent\\ResponsesError\\Response',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\AuthErrorResponse',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\AuthErrorResponse',
                'schemaNullable' => false,
            ],
            409 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Agent\\ResponsesError\\Response',
                'schemaNullable' => false,
            ],
            413 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Agent\\ResponsesError\\Response',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Agent\\ResponsesError\\Response',
                'schemaNullable' => false,
            ],
            502 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Agent\\ResponsesError\\Response',
                'schemaNullable' => false,
            ],
            503 => [
                'type' => '\\CommercetoolsSDK\\DTOs\\Agent\\ResponsesError\\Response',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\CommercetoolsSDK\\DTOs\\Agent\\ResponsesSuccess',
        'requestBody' => [
            'type' => '\\CommercetoolsSDK\\DTOs\\Agent\\Responses\\Request',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Create Cart, Quote Request, or Shopping List from Unstructured Input
     *
     * Turns a natural-language prompt, optionally with supporting files, into a created [Cart](ctp:api:type:Cart), [QuoteRequest](ctp:api:type:QuoteRequest), or [ShoppingList](ctp:api:type:ShoppingList), returned in commercetools REST representation. A Cart or QuoteRequest can also be created from an existing Shopping List referenced in `shoppingList`. The entity to create is set by `outputType` and is never inferred from the input.
     *
     * A [ShoppingList](ctp:api:type:ShoppingList) additionally requires a name for the list in the input. Intake never invents one. Unlike a Cart or Quote Request, a Shopping List does not require a country.
     *
     * Non-fatal issues, such as requested Products that could not be matched to the catalog or a file that failed to parse, are reported as `warnings` alongside a successful `201` response rather than failing the request.
     *
     * Accepts either an `application/json` body or a `multipart/form-data` request. An `application/json` body requires `prompt` unless it sets `shoppingList`. A `multipart/form-data` request requires `prompt`, an uploaded file, or `shoppingList`. A request that sets `shoppingList` doesn't need `prompt` and can't include files. See [Multipart form data](/api/projects/intake#multipart-form-data) for the file upload format.
     *
     * If Intake is not enabled for the Project, a [FeatureDisabled](ctp:api:type:AgentFeatureDisabledError) error is returned.
     *
     * For a list of possible errors returned by Intake, see [Intake Errors](/api/errors#intake) type.
     */
    public function post(string $projectKey, \CommercetoolsSDK\DTOs\Agent\Responses\Request $body): \CommercetoolsSDK\DTOs\Agent\ResponsesSuccess
    {
        /** @var \CommercetoolsSDK\DTOs\Agent\ResponsesSuccess $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['projectKey' => $projectKey], body: $body);
        return $result;
    }
}
