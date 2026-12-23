<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProjectUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProjectUpdate extends DTO
{
    #[Required]
    public ProjectUpdateActions $actions;

    #[Required]
    public int $version;
}
