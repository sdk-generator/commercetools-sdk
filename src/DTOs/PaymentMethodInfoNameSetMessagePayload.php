<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentMethodInfoNameSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public LocalizedString $name;

    public LocalizedString $oldName;
}
