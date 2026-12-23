<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\Type;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WhitespaceTokenizer extends DTO
{
    #[Required]
    public Type $type;
}
