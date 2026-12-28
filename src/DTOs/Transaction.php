<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\{TransactionState, TransactionType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Transaction extends DTO
{
    #[Required]
    public CentPrecisionMoney $amount;

    public CustomFields $custom;

    #[Required]
    public string $id;

    public string $interactionId;

    public string $interfaceId;

    #[Required]
    public TransactionState $state;

    public string $timestamp;

    #[Required]
    public TransactionType $type;
}
