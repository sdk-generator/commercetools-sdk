<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderSearchOrExpression\OrModel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderSearchOrExpression extends DTO
{
    #[Required]
    public OrModel $or;
}
