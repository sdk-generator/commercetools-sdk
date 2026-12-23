<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\McpServerSetToolCustomizationsActionToolCustomizations;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class McpServerSetToolCustomizationsAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public McpServerSetToolCustomizationsActionToolCustomizations $toolCustomizations;
}
