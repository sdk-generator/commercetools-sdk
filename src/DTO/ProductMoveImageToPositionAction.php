<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductMoveImageToPositionAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $imageUrl;

    #[Required]
    public int $position;

    public string $sku;

    public bool $staged;

    public int $variantId;
}
