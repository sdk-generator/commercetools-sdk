<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetParcelMeasurementsAction extends DTO
{
    #[Required]
    public string $action;

    public ParcelMeasurements $measurements;

    public string $parcelId;

    public string $parcelKey;
}
