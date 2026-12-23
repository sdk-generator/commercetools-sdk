<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\QuoteState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QuoteChangeQuoteStateAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public QuoteState $quoteState;
}
