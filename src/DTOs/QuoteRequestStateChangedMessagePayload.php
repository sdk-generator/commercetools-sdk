<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\QuoteRequestState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QuoteRequestStateChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public QuoteRequestState $oldQuoteRequestState;

    #[Required]
    public QuoteRequestState $quoteRequestState;
}
