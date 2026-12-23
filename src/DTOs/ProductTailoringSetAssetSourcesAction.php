<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductTailoringSetAssetSourcesActionSources;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ProductTailoringSetAssetSourcesAction extends DTO
{
    #[Required]
    public string $action;

    public string $assetId;

    public string $assetKey;

    public string $sku;

    #[Required, Items(min: 1)]
    public ProductTailoringSetAssetSourcesActionSources $sources;

    public bool $staged;

    public int $variantId;
}
