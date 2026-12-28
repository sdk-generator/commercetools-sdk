<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ClassificationShippingRateInput extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $key;

    #[Required]
    public LocalizedString $label;
}
