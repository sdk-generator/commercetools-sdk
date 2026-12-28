<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\QuoteState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QuoteStateChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public QuoteState $oldQuoteState;

    #[Required]
    public QuoteState $quoteState;
}
