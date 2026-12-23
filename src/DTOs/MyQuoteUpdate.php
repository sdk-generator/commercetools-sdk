<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\MyQuoteUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyQuoteUpdate extends DTO
{
    #[Required]
    public MyQuoteUpdateActions $actions;

    #[Required]
    public int $version;
}
