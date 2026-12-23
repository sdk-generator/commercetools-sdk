<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantMoveImageToPositionAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $imageUrl;

    #[Required]
    public int $position;

    public bool $staged;
}
