<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ContainerAndKey extends DTO
{
    #[Required]
    public string $container;

    #[Required]
    public string $key;
}
