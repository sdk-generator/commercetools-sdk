<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderUpdate extends DTO
{
    #[Required]
    public OrderUpdateActions $actions;

    #[Required]
    public int $version;
}
