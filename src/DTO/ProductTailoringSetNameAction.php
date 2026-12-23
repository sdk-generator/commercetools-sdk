<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringSetNameAction extends DTO
{
    #[Required]
    public string $action;

    public LocalizedString $name;

    public bool $staged;
}
