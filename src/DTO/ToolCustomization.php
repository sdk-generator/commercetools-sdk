<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\ToolCustomizationParameters;
use \CommercetoolsSDK\Enums\McpServerTool;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ToolCustomization extends DTO
{
    public string $description;

    public ToolCustomizationParameters $parameters;

    #[Required]
    public McpServerTool $tool;
}
