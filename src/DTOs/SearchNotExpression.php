<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\SearchNotExpression\Not;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchNotExpression extends DTO
{
    #[Required]
    public Not $not;
}
