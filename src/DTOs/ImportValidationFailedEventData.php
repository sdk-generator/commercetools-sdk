<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ImportValidationFailedEventData extends DTO
{
    #[Required]
    public string $id;

    #[Required]
    public string $importContainerKey;

    #[Required]
    public int $version;
}
