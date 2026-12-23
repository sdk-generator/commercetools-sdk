<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductChangeNameAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public LocalizedString $name;

    public bool $staged;
}
