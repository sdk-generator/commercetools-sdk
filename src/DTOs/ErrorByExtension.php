<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ErrorByExtension extends DTO
{
    #[Required]
    public string $id;

    public string $key;
}
