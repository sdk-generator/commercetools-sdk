<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ItemState extends DTO
{
    #[Required]
    public int $quantity;

    #[Required]
    public StateReference $state;
}
