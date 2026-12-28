<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantRemoveImageAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $imageUrl;

    public bool $staged;
}
