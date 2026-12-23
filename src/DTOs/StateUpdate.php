<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StateUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StateUpdate extends DTO
{
    #[Required]
    public StateUpdateActions $actions;

    #[Required]
    public int $version;
}
