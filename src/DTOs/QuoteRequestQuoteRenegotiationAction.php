<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QuoteRequestQuoteRenegotiationAction extends DTO
{
    #[Required]
    public string $action;

    public string $buyerComment;
}
