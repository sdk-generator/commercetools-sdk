<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderEditSetStagedActionsAction\StagedActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderEditSetStagedActionsAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public StagedActions $stagedActions;
}
