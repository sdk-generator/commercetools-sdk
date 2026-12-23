<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ReviewSetTargetAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public stdClass $target;
}
