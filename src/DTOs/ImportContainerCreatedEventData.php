<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ImportContainerCreatedEventData extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $key;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;
}
