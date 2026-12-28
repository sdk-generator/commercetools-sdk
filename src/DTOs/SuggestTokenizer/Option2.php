<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\SuggestTokenizer;

use \CommercetoolsSDK\Enums\CustomTokenizerType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option2 extends DTO
{
    #[Required]
    public CustomTokenizerType $type;
}
