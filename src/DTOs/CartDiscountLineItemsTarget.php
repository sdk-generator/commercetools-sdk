<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountLineItemsTarget extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $predicate;
}
