<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchFuzzyExpression extends DTO
{
    #[Required]
    public SearchFuzzyValue $fuzzy;
}
