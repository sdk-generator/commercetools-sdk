<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringChangeAssetNameAction extends DTO
{
    #[Required]
    public string $action;

    public string $assetId;

    public string $assetKey;

    #[Required]
    public LocalizedString $name;

    public string $sku;

    public bool $staged;

    public int $variantId;
}
