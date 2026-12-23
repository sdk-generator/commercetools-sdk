<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\McpServerTypeTools;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class McpServerType extends DTO
{
    #[Required]
    public string $majorVersion;

    #[Required]
    public McpServerTypeTools $tools;

    #[Required]
    public string $type;
}
