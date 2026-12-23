<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\Strings;
use \CommercetoolsSDK\Enums\Type;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomTokenizer extends DTO
{
    #[Required]
    public Type $type;

    #[Required]
    public Strings $inputs;
}
