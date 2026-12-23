<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PriceTierDraft extends DTO
{
    #[Required]
    public int $minimumQuantity;

    #[Required]
    public Money $value;
}
