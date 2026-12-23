<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Api;

use \UnexpectedValueException;
use \CommercetoolsSDK\CommercetoolsSDK;
use \CommercetoolsSDK\DTOs\{
    AgentResponsesCartSuccess, AgentResponsesErrorResponse, AgentResponsesMultipartRequest,
    AgentResponsesQuoteRequestSuccess, AgentResponsesRequest, AgentResponsesShoppingListSuccess, AuthErrorResponse
};
use \CommercetoolsSDK\Enums\PostByProjectKeyAgentsIntakeV1ResponsesContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Request\UriParams;

final class AgentsIntakeV1ResponsesApi extends CommercetoolsSDK
{
    public static function postByProjectKey(
        string $projectKey,
        AgentResponsesRequest|AgentResponsesMultipartRequest $body,
        ?PostByProjectKeyAgentsIntakeV1ResponsesContentType $contentType = null,
        ?Connector $connector = null,
    ): AgentResponsesCartSuccess|AgentResponsesQuoteRequestSuccess|AgentResponsesShoppingListSuccess {
        /** @var AgentResponsesCartSuccess|AgentResponsesQuoteRequestSuccess|AgentResponsesShoppingListSuccess $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/{projectKey}/agents/intake/v1/responses',
            path: new UriParams(['projectKey' => $projectKey]),
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'oauth_2_0' => [
                        'manage_intake_agent:' . $projectKey,
                    ],
                ],
            ],
            responses: [201 => new Discriminator('entityType', ['Cart' => AgentResponsesCartSuccess::class, 'QuoteRequest' => AgentResponsesQuoteRequestSuccess::class, 'ShoppingList' => AgentResponsesShoppingListSuccess::class]), 400 => AgentResponsesErrorResponse::class, 401 => AuthErrorResponse::class, 403 => AuthErrorResponse::class, 409 => AgentResponsesErrorResponse::class, 413 => AgentResponsesErrorResponse::class, 500 => AgentResponsesErrorResponse::class, 502 => AgentResponsesErrorResponse::class, 503 => AgentResponsesErrorResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
