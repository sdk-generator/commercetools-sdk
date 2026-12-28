<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\McpServerSetToolsAction\Tools;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class McpServerSetToolsAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public Tools $tools;
}
