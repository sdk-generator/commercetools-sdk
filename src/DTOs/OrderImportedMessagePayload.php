<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderImportedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public Order $order;
}
