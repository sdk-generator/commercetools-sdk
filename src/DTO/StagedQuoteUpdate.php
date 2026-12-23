<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\StagedQuoteUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedQuoteUpdate extends DTO
{
    #[Required]
    public StagedQuoteUpdateActions $actions;

    #[Required]
    public int $version;
}
