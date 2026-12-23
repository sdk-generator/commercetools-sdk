<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantSetAssetCustomFieldAction extends DTO
{
    #[Required]
    public string $action;

    public string $assetId;

    public string $assetKey;

    #[Required]
    public string $name;

    public bool $staged;

    public mixed $value;
}
