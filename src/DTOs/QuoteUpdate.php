<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\QuoteUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QuoteUpdate extends DTO
{
    #[Required]
    public QuoteUpdateActions $actions;

    #[Required]
    public int $version;
}
