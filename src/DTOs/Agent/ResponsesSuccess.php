<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Agent;

/**
 * Successful `201` response from a [/responses](/api/projects/intake#create-a-cart-quote-request-or-shopping-list) request. Returns the created entity in commercetools REST representation, together with any non-fatal `warnings`.
 *
 * The concrete type depends on `entityType`:
 *
 * - [AgentResponsesCartSuccess](ctp:api:type:AgentResponsesCartSuccess) when a [Cart](ctp:api:type:Cart) was created
 * - [AgentResponsesQuoteRequestSuccess](ctp:api:type:AgentResponsesQuoteRequestSuccess) when a [QuoteRequest](ctp:api:type:QuoteRequest) was created
 * - [AgentResponsesShoppingListSuccess](ctp:api:type:AgentResponsesShoppingListSuccess) when a [ShoppingList](ctp:api:type:ShoppingList) was created
 */
class ResponsesSuccess extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'entityType',
        'threadId',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'entityType';
    public const array DISCRIMINATOR_MAPPING = [
        'AgentResponsesCartSuccess' => 'CommercetoolsSDK\\DTOs\\Agent\\ResponsesCartSuccess',
        'AgentResponsesQuoteRequestSuccess' => 'CommercetoolsSDK\\DTOs\\Agent\\ResponsesQuoteRequestSuccess',
        'AgentResponsesShoppingListSuccess' => 'CommercetoolsSDK\\DTOs\\Agent\\ResponsesShoppingListSuccess',
        'Cart' => 'CommercetoolsSDK\\DTOs\\Agent\\ResponsesCartSuccess',
        'QuoteRequest' => 'CommercetoolsSDK\\DTOs\\Agent\\ResponsesQuoteRequestSuccess',
        'ShoppingList' => 'CommercetoolsSDK\\DTOs\\Agent\\ResponsesShoppingListSuccess',
    ];

    protected const array VALIDATION = [
        'warnings' => [
            'minItems' => 1,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\ResponsesOutputTypeEnum $entityType;
    /**
     * Identifier of the workflow run that produced this response.
     */
    public string $threadId;
    /**
     * Non-fatal issues encountered while processing the request. Present only when at least one warning is returned.
     */
    public \CommercetoolsSDK\Collections\WarningObjectArray $warnings {
        set {
            $this->assigning('warnings', $value);
            $this->warnings = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'entityType' => is_string($value) ? $this->entityType = \CommercetoolsSDK\Enums\ResponsesOutputTypeEnum::from($value) : parent::assignMember($name, $value),
            'threadId' => is_string($value) ? $this->threadId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
