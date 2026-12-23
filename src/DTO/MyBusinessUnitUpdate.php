<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\MyBusinessUnitUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyBusinessUnitUpdate extends DTO
{
    #[Required]
    public MyBusinessUnitUpdateActions $actions;

    #[Required]
    public int $version;
}
