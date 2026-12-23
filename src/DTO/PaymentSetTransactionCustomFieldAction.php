<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentSetTransactionCustomFieldAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $name;

    #[Required]
    public string $transactionId;

    public mixed $value;
}
