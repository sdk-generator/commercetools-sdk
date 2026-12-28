<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringSetAssetTagsAction extends DTO
{
    #[Required]
    public string $action;

    public string $assetId;

    public string $assetKey;

    public string $sku;

    public bool $staged;

    public Strings $tags;

    public int $variantId;
}
