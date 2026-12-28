<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ProductTailoringAddAssetAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public AssetDraft $asset;

    #[Format('int32')]
    public int $position;

    public string $sku;

    public bool $staged;

    public int $variantId;
}
