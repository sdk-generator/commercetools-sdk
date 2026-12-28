<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\FacetTypes;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FilteredFacetResult extends DTO
{
    #[Required]
    public FacetTypes $type;

    #[Required]
    public int $count;

    public int $productCount;
}
