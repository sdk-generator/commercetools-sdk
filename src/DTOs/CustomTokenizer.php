<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \CommercetoolsSDK\Enums\CustomTokenizerType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomTokenizer extends DTO
{
    #[Required]
    public CustomTokenizerType $type;

    #[Required]
    public Strings $inputs;
}
