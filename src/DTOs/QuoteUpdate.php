<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\QuoteUpdate\Actions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QuoteUpdate extends DTO
{
    #[Required]
    public Actions $actions;

    #[Required]
    public int $version;
}
