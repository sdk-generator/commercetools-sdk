<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ItemShippingTargetArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ItemShippingDetails extends DTO
{
    #[Required]
    public ItemShippingTargetArray $targets;

    #[Required]
    public bool $valid;
}
