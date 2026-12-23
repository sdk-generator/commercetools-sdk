<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\AssociateRoleInheritanceMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class McpServerSetStateAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public AssociateRoleInheritanceMode $state;
}
