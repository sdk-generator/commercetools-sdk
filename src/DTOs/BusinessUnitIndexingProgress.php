<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class BusinessUnitIndexingProgress extends DTO
{
    #[Required, Format('int32')]
    public int $estimatedTotal;

    #[Required, Format('int32')]
    public int $failed;

    #[Required, Format('int32')]
    public int $indexed;
}
