<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AssetSourceArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CategorySetAssetSourcesAction extends DTO
{
    #[Required]
    public string $action;

    public string $assetId;

    public string $assetKey;

    #[Required]
    public AssetSourceArray $sources;
}
