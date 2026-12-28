<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AgentResponsesCartSuccess\Warnings;
use \CommercetoolsSDK\Enums\AgentResponsesOutputType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AgentResponsesShoppingListSuccess extends DTO
{
    #[Required]
    public AgentResponsesOutputType $entityType;

    #[Required]
    public string $threadId;

    #[Length(min: 1)]
    public Warnings $warnings;

    #[Required]
    public ShoppingList $entity;
}
