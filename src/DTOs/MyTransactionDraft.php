<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\TransactionType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyTransactionDraft extends DTO
{
    #[Required]
    public Money $amount;

    public CustomFieldsDraft $custom;

    public string $interactionId;

    public string $interfaceId;

    public string $timestamp;

    #[Required]
    public TransactionType $type;
}
