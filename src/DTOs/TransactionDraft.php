<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\{TransactionDraftState, TransactionType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TransactionDraft extends DTO
{
    #[Required]
    public Money $amount;

    public CustomFieldsDraft $custom;

    public string $interactionId;

    public string $interfaceId;

    public TransactionDraftState $state;

    public string $timestamp;

    #[Required]
    public TransactionType $type;
}
