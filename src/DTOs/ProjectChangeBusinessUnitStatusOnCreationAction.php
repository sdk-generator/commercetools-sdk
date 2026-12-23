<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\BusinessUnitConfigurationStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProjectChangeBusinessUnitStatusOnCreationAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public BusinessUnitConfigurationStatus $status;
}
