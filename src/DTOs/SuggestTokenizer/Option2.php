<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\SuggestTokenizer;

use \CommercetoolsSDK\Enums\SuggestTokenizer\Option2Type;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option2 extends DTO
{
    #[Required]
    public Option2Type $type;
}
