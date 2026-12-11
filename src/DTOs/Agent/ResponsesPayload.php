<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Agent;

/**
 * Structured fields for the `payload` part of a `multipart/form-data` [/responses](/api/projects/intake#create-a-cart-quote-request-or-shopping-list) request to Intake. `prompt` is optional when files are attached or `shoppingList` is set.
 *
 * For an `application/json` request, use [AgentResponsesRequest](ctp:api:type:AgentResponsesRequest) instead.
 */
final class ResponsesPayload extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'locale',
        'outputType',
    ];

    public \CommercetoolsSDK\DTOs\BusinessUnit\ResourceIdentifier $businessUnit;
    /**
     * A valid BCP 47 language tag, for example `en-US`.
     */
    public string $locale;
    public \CommercetoolsSDK\Enums\ResponsesOutputTypeEnum $outputType;
    /**
     * Natural-language description of the entity to create, such as the body of an email or a note. Required if no file is attached and `shoppingList` is not set. For a Shopping List, the name of the list must be stated in either the prompt or an attached file.
     */
    public string $prompt;
    public \CommercetoolsSDK\DTOs\ShoppingList\ResourceIdentifier $shoppingList;
    public \CommercetoolsSDK\DTOs\Store\ResourceIdentifier $store;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'locale' => is_string($value) ? $this->locale = $value : parent::assignMember($name, $value),
            'outputType' => is_string($value) ? $this->outputType = \CommercetoolsSDK\Enums\ResponsesOutputTypeEnum::from($value) : parent::assignMember($name, $value),
            'prompt' => is_string($value) ? $this->prompt = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
