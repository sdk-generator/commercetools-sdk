<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CategorySetAssetKeyAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $assetId;

    public string $assetKey;
}
