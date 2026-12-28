<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class MessagesConfigurationDraft extends DTO
{
    #[Required, Format('int32'), Range(min: 1, max: 90)]
    public int $deleteDaysAfterCreation;

    #[Required]
    public bool $enabled;
}
