<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AttributeLocalizedEnumValue extends DTO
{
    #[Required]
    public string $key;

    #[Required]
    public LocalizedString $label;
}
