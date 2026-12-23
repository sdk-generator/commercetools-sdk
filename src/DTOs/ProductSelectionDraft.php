<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\Enums\{ProductSelectionDraftMode, ProductSelectionDraftType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSelectionDraft extends DTO
{
    public CustomFieldsDraft $custom;

    public string $key;

    public ProductSelectionDraftMode $mode;

    #[Required]
    public LocalizedString $name;

    public ProductSelectionDraftType $type;
}
