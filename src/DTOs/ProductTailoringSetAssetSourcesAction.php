<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AssetSourceArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ProductTailoringSetAssetSourcesAction extends DTO
{
    #[Required]
    public string $action;

    public string $assetId;

    public string $assetKey;

    public string $sku;

    #[Required, Length(min: 1)]
    public AssetSourceArray $sources;

    public bool $staged;

    public int $variantId;
}
