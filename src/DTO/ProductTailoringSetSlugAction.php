<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringSetSlugAction extends DTO
{
    #[Required]
    public string $action;

    public LocalizedString $slug;

    public bool $staged;
}
