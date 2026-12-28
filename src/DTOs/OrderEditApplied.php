<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderEditApplied extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $appliedAt;

    #[Required]
    public OrderExcerpt $excerptAfterEdit;

    #[Required]
    public OrderExcerpt $excerptBeforeEdit;
}
