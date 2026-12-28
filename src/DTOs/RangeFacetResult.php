<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\FacetRangeArray;
use \CommercetoolsSDK\Enums\FacetTypes;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RangeFacetResult extends DTO
{
    #[Required]
    public FacetTypes $type;

    #[Required]
    public FacetRangeArray $ranges;
}
