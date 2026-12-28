<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomLineItemRecurrenceInfoDraft extends DTO
{
    #[Required]
    public RecurrencePolicyResourceIdentifier $recurrencePolicy;
}
