<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \CommercetoolsSDK\Enums\Type2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomTokenizer extends DTO
{
    #[Required]
    public Type2 $type;

    #[Required]
    public Strings $inputs;
}
