<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StoreUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StoreUpdate extends DTO
{
    #[Required]
    public StoreUpdateActions $actions;

    #[Required]
    public int $version;
}
