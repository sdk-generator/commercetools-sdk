<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ExtensionUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ExtensionUpdate extends DTO
{
    #[Required]
    public ExtensionUpdateActions $actions;

    #[Required]
    public int $version;
}
