<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\TermFacetResultTerms;
use \CommercetoolsSDK\Enums\{FacetTypes, TermFacetResultType};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class TermFacetResult extends DTO
{
    #[Required]
    public FacetTypes $type;

    #[Required]
    public TermFacetResultType $dataType;

    #[Required]
    public int $missing;

    #[Required]
    public int $other;

    #[Required, Items(max: 200)]
    public TermFacetResultTerms $terms;

    #[Required]
    public int $total;
}
