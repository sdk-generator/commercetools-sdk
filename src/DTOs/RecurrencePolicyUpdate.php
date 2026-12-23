<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\RecurrencePolicyUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RecurrencePolicyUpdate extends DTO
{
    #[Required]
    public RecurrencePolicyUpdateActions $actions;

    #[Required]
    public int $version;
}
