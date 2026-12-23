<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\CustomerSearchStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProjectChangeCustomerSearchStatusAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public CustomerSearchStatus $status;
}
