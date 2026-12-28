<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringSetMetaKeywordsAction extends DTO
{
    #[Required]
    public string $action;

    public LocalizedString $metaKeywords;

    public bool $staged;
}
