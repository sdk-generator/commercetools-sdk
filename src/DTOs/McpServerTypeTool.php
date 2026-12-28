<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \CommercetoolsSDK\Enums\McpServerTypeToolOperationType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class McpServerTypeTool extends DTO
{
    public string $description;

    public Strings $groups;

    #[Required]
    public string $name;

    public McpServerTypeToolOperationType $operationType;
}
