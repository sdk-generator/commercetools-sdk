<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\UpdateActionArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Update extends DTO
{
    #[Required]
    public UpdateActionArray $actions;

    #[Required]
    public int $version;
}
