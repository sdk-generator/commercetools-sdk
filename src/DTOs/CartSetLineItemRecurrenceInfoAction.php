<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartSetLineItemRecurrenceInfoAction extends DTO
{
    #[Required]
    public string $action;

    public string $lineItemId;

    public string $lineItemKey;

    public LineItemRecurrenceInfoDraft $recurrenceInfo;
}
