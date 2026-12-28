<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\PriceSelectionMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LineItemRecurrenceInfoDraft extends DTO
{
    #[Required]
    public PriceSelectionMode $priceSelectionMode;

    #[Required]
    public RecurrencePolicyResourceIdentifier $recurrencePolicy;
}
