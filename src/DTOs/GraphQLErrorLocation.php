<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GraphQLErrorLocation extends DTO
{
    #[Required]
    public int $column;

    #[Required]
    public int $line;
}
