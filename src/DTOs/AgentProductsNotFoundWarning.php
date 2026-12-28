<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AgentProductsNotFoundWarning extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required, Length(min: 1)]
    public Strings $products;
}
