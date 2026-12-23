<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\DiscountGroupUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DiscountGroupUpdate extends DTO
{
    #[Required]
    public DiscountGroupUpdateActions $actions;

    #[Required]
    public int $version;
}
