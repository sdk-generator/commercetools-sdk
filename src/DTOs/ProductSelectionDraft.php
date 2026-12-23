<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\Enums\{Mode, Type3};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSelectionDraft extends DTO
{
    public CustomFieldsDraft $custom;

    public string $key;

    public Mode $mode;

    #[Required]
    public LocalizedString $name;

    public Type3 $type;
}
