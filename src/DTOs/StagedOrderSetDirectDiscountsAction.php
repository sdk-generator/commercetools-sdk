<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\DirectDiscountDraftArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetDirectDiscountsAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public DirectDiscountDraftArray $discounts;
}
