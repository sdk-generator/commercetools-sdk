<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyOrderFromQuoteDraft extends DTO
{
    #[Required]
    public string $id;

    public bool $quoteStateToAccepted;

    #[Required]
    public int $version;
}
