<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ParcelMeasurements extends DTO
{
    #[Format('int32')]
    public int $heightInMillimeter;

    #[Format('int32')]
    public int $lengthInMillimeter;

    #[Format('int32')]
    public int $weightInGram;

    #[Format('int32')]
    public int $widthInMillimeter;
}
