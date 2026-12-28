<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\BusinessUnitSearchStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProjectChangeBusinessUnitSearchStatusAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public BusinessUnitSearchStatus $status;
}
