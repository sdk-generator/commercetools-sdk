<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\FacetTermArray;
use \CommercetoolsSDK\Enums\{FacetTypes, TermFacetResultType};
use \SDKRuntime\Attributes\{Length, Required};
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

    #[Required, Length(max: 200)]
    public FacetTermArray $terms;

    #[Required]
    public int $total;
}
