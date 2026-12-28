<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductCatalogData extends DTO
{
    #[Required]
    public ProductData $current;

    #[Required]
    public bool $hasStagedChanges;

    #[Required]
    public bool $published;

    #[Required]
    public ProductData $staged;
}
