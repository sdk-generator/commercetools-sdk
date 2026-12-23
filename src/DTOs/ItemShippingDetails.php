<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ItemShippingDetailsTargets;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ItemShippingDetails extends DTO
{
    #[Required]
    public ItemShippingDetailsTargets $targets;

    #[Required]
    public bool $valid;
}
