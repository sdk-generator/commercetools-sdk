<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StateResourceIdentifierArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StateSetTransitionsAction extends DTO
{
    #[Required]
    public string $action;

    public StateResourceIdentifierArray $transitions;
}
