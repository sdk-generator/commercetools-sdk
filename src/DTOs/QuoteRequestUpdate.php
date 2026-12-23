<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\QuoteRequestUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QuoteRequestUpdate extends DTO
{
    #[Required]
    public QuoteRequestUpdateActions $actions;

    #[Required]
    public int $version;
}
