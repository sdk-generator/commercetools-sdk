<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ExtensionTriggerActions;
use \CommercetoolsSDK\Enums\ExtensionResourceTypeId;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ExtensionTrigger extends DTO
{
    #[Required]
    public ExtensionTriggerActions $actions;

    public string $condition;

    #[Required]
    public ExtensionResourceTypeId $resourceTypeId;
}
