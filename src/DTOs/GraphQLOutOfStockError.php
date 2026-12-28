<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GraphQLOutOfStockError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public Strings $lineItems;

    #[Required]
    public Strings $skus;
}
