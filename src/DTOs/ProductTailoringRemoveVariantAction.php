<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringRemoveVariantAction extends DTO
{
    #[Required]
    public string $action;

    public int $id;

    public string $sku;

    public bool $staged;
}
