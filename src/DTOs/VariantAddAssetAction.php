<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class VariantAddAssetAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public AssetDraft $asset;

    #[Format('int32')]
    public int $position;

    public bool $staged;
}
