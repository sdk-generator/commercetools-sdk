<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantSetAssetDescriptionAction extends DTO
{
    #[Required]
    public string $action;

    public string $assetId;

    public string $assetKey;

    public LocalizedString $description;

    public bool $staged;
}
