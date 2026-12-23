<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetDirectDiscountsIgnoreCartDiscountsAction extends DTO
{
    #[Required]
    public string $action;

    public bool $directDiscountsIgnoreCartDiscounts;
}
