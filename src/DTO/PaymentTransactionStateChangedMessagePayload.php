<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\TransactionState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentTransactionStateChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public TransactionState $state;

    #[Required]
    public string $transactionId;
}
