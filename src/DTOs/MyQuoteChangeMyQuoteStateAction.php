<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\MyQuoteState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyQuoteChangeMyQuoteStateAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public MyQuoteState $quoteState;
}
