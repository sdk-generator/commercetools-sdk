<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ParameterOverrideArray;
use \CommercetoolsSDK\Enums\McpServerTool;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ToolCustomization extends DTO
{
    public string $description;

    public ParameterOverrideArray $parameters;

    #[Required]
    public McpServerTool $tool;
}
