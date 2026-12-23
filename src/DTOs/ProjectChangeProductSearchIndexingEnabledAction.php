<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\Mode2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProjectChangeProductSearchIndexingEnabledAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public bool $enabled;

    public Mode2 $mode;
}
