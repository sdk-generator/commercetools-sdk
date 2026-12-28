<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\StateTypeEnum;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StateChangeTypeAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public StateTypeEnum $type;
}
