<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ProductTailoringSetAssetKeyAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $assetId;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $assetKey;

    public string $sku;

    public bool $staged;

    public int $variantId;
}
