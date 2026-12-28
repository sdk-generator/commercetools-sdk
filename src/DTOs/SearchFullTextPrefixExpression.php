<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchFullTextPrefixExpression extends DTO
{
    #[Required]
    public SearchFullTextPrefixValue $fullTextPrefix;
}
