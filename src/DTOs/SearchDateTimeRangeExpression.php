<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchDateTimeRangeExpression extends DTO
{
    #[Required]
    public SearchDateTimeRangeValue $range;
}
