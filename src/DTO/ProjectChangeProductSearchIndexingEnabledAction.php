<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\ProductSearchIndexingMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProjectChangeProductSearchIndexingEnabledAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public bool $enabled;

    public ProductSearchIndexingMode $mode;
}
