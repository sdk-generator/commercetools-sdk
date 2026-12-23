<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\McpServerTool;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class McpServerRemoveToolAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public McpServerTool $tool;
}
