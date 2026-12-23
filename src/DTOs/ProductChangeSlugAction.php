<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductChangeSlugAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public LocalizedString $slug;

    public bool $staged;
}
