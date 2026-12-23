<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderEditApply extends DTO
{
    #[Required]
    public int $editVersion;

    #[Required]
    public int $resourceVersion;
}
