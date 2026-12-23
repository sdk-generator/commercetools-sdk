<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedQuoteTransitionStateAction extends DTO
{
    #[Required]
    public string $action;

    public bool $force;

    #[Required]
    public StateResourceIdentifier $state;
}
