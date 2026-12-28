<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class ExtensionSetTimeoutInMsAction extends DTO
{
    #[Required]
    public string $action;

    #[Range(max: 10000)]
    public int $timeoutInMs;
}
