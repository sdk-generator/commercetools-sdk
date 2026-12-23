<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\RangeFacetResultRanges;
use \CommercetoolsSDK\Enums\FacetTypes;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RangeFacetResult extends DTO
{
    #[Required]
    public FacetTypes $type;

    #[Required]
    public RangeFacetResultRanges $ranges;
}
