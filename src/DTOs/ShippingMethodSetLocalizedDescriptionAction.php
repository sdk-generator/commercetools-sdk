<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ShippingMethodSetLocalizedDescriptionAction extends DTO
{
    #[Required]
    public string $action;

    public LocalizedString $localizedDescription;
}
