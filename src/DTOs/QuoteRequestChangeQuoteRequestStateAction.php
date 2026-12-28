<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\QuoteRequestState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QuoteRequestChangeQuoteRequestStateAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public QuoteRequestState $quoteRequestState;
}
