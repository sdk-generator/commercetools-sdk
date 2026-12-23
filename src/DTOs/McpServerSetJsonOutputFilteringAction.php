<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class McpServerSetJsonOutputFilteringAction extends DTO
{
    #[Required]
    public string $action;

    public McpServerJsonOutputFiltering $jsonOutputFiltering;
}
