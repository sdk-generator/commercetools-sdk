<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\AgentResponsesOutputType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AgentResponsesRequest extends DTO
{
    public BusinessUnitResourceIdentifier $businessUnit;

    #[Required]
    public string $locale;

    #[Required]
    public AgentResponsesOutputType $outputType;

    public string $prompt;

    public ShoppingListResourceIdentifier $shoppingList;

    public StoreResourceIdentifier $store;
}
