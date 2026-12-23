<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class AssetDimensions extends DTO
{
    #[Required, Format('int32')]
    public int $h;

    #[Required, Format('int32')]
    public int $w;
}
