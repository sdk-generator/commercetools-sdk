<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ExtensionChangeTriggersActionTriggers;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ExtensionChangeTriggersAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ExtensionChangeTriggersActionTriggers $triggers;
}
