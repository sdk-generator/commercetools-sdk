<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Agents\Intake\V1;

final class Responses extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** POST /{projectKey}/agents/intake/v1/responses [operationId: post.by.projectKey.agents.intake.v1.responses] */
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
    public static function post(string $projectKey, \CommercetoolsSDK\DTOs\Agent\Responses\Request $body): \CommercetoolsSDK\DTOs\Agent\ResponsesSuccess
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Agents\Intake\V1\Responses::class)->post($projectKey, $body);
    }
}
