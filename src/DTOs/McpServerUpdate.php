<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\McpServerUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class McpServerUpdate extends DTO
{
    #[Required]
    public McpServerUpdateActions $actions;

    #[Required]
    public int $version;
}
