<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchNumberRangeExpression extends DTO
{
    #[Required]
    public SearchNumberRangeValue $range;
}
