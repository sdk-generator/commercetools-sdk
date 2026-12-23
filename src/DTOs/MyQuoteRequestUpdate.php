<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\MyQuoteRequestUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyQuoteRequestUpdate extends DTO
{
    #[Required]
    public MyQuoteRequestUpdateActions $actions;

    #[Required]
    public int $version;
}
