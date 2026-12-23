<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\Enums\{ProductSelectionMode, ProductSelectionTypeEnum};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSelectionDraft extends DTO
{
    public CustomFieldsDraft $custom;

    public string $key;

    public ProductSelectionMode $mode;

    #[Required]
    public LocalizedString $name;

    public ProductSelectionTypeEnum $type;
}
