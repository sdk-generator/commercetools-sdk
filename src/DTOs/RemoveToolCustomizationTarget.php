<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\McpServerTool;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RemoveToolCustomizationTarget extends DTO
{
    #[Required]
    public McpServerTool $tool;
}
