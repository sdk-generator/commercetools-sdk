<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentSetTransactionInterfaceIdAction extends DTO
{
    #[Required]
    public string $action;

    public string $interfaceId;

    #[Required]
    public string $transactionId;
}
