<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\VariantSetAssetsActionAssets;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantSetAssetsAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public VariantSetAssetsActionAssets $assets;

    public bool $staged;
}
