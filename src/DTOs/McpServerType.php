<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\McpServerTypeToolArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class McpServerType extends DTO
{
    #[Required]
    public string $majorVersion;

    #[Required]
    public McpServerTypeToolArray $tools;

    #[Required]
    public string $type;
}
