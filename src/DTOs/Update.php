<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\UpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Update extends DTO
{
    #[Required]
    public UpdateActions $actions;

    #[Required]
    public int $version;
}
