<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetParcelCustomFieldAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $name;

    public string $parcelId;

    public string $parcelKey;

    public mixed $value;
}
