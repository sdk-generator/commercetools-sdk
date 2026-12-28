<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\McpServerState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class McpServerSetStateAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public McpServerState $state;
}
