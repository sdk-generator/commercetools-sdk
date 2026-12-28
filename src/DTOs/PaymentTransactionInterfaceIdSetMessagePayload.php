<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentTransactionInterfaceIdSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public string $newInterfaceId;

    public string $oldInterfaceId;

    #[Required]
    public string $transactionId;
}
