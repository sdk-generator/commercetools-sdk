<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \CommercetoolsSDK\Enums\ProductSelectionTypeEnum;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class IndividualExclusionProductSelectionType extends DTO
{
    #[Required]
    public ProductSelectionTypeEnum $type;

    #[Required]
    public LocalizedString $name;
}
