<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AgentFileNotProcessedWarning extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required]
    public string $fileName;
}
