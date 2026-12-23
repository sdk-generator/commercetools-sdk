<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AgentResponsesCartSuccessWarnings;
use \CommercetoolsSDK\Enums\AgentResponsesOutputType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class AgentResponsesQuoteRequestSuccess extends DTO
{
    #[Required]
    public AgentResponsesOutputType $entityType;

    #[Required]
    public string $threadId;

    #[Items(min: 1)]
    public AgentResponsesCartSuccessWarnings $warnings;

    #[Required]
    public string $cartId;

    #[Required]
    public QuoteRequest $entity;
}
