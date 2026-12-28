<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\RecurringOrderState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RecurringOrderStateChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public RecurringOrderState $oldState;

    #[Required]
    public RecurringOrderState $state;
}
