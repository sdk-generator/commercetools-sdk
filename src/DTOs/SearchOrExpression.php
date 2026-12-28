<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\SearchOrExpression\OrModel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchOrExpression extends DTO
{
    #[Required]
    public OrModel $or;
}
