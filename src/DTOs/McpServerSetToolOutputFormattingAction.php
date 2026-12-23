<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\McpServerToolOutputFormatting;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class McpServerSetToolOutputFormattingAction extends DTO
{
    #[Required]
    public string $action;

    public McpServerToolOutputFormatting $toolOutputFormatting;
}
