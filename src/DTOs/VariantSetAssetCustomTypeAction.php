<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\FieldContainer;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantSetAssetCustomTypeAction extends DTO
{
    #[Required]
    public string $action;

    public string $assetId;

    public string $assetKey;

    public FieldContainer $fields;

    public bool $staged;

    public TypeResourceIdentifier $type;
}
