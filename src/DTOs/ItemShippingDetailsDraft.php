<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ItemShippingDetailsDraftTargets;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ItemShippingDetailsDraft extends DTO
{
    #[Required]
    public ItemShippingDetailsDraftTargets $targets;
}
