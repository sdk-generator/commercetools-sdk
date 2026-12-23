<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\TransactionState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentChangeTransactionStateAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public TransactionState $state;

    #[Required]
    public string $transactionId;
}
