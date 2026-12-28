<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CategoryRemoveAssetAction extends DTO
{
    #[Required]
    public string $action;

    public string $assetId;

    public string $assetKey;
}
