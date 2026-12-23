<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\OrderSearchStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProjectChangeOrderSearchStatusAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public OrderSearchStatus $status;
}
