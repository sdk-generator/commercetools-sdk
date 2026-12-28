<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CannotUpdateReservationWarning extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required]
    public string $lineItemId;

    #[Required]
    public string $productId;

    #[Required]
    public float $requestedQuantity;

    #[Required]
    public float $reservedQuantity;

    public string $sku;

    public string $supplyChannel;
}
