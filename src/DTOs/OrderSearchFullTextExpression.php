<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderSearchFullTextExpression extends DTO
{
    #[Required]
    public OrderSearchFullTextValue $fullText;
}
