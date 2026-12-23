<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\DiscountCodeUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DiscountCodeUpdate extends DTO
{
    #[Required]
    public DiscountCodeUpdateActions $actions;

    #[Required]
    public int $version;
}
