<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Agent\Responses;

/**
 * JSON body for an `application/json` [/responses](/api/projects/intake#create-a-cart-quote-request-or-shopping-list) request to Intake. `prompt` is required unless `shoppingList` is set.
 *
 * To attach files, send a `multipart/form-data` request with an [AgentResponsesPayload](ctp:api:type:AgentResponsesPayload) as the `payload` part.
 */
final class Request extends \SDKGenerator\Runtime\DTO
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
     * Natural-language description of the entity to create, such as the body of an email or a note. Required if `shoppingList` is not set. For a Shopping List, it must state the name of the list.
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
