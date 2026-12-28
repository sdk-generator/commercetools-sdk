<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CannotCreateReservationWarning extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required]
    public string $productId;

    #[Required]
    public float $quantity;

    public string $sku;

    public string $supplyChannel;
}
