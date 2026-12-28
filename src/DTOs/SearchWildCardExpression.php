<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchWildCardExpression extends DTO
{
    #[Required]
    public SearchAnyValue $wildcard;
}
