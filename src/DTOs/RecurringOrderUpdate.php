<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\RecurringOrderUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RecurringOrderUpdate extends DTO
{
    #[Required]
    public RecurringOrderUpdateActions $actions;

    #[Required]
    public int $version;
}
