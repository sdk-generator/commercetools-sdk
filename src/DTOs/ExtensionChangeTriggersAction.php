<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ExtensionTriggerArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ExtensionChangeTriggersAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ExtensionTriggerArray $triggers;
}
