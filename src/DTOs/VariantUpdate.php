<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\VariantUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantUpdate extends DTO
{
    #[Required]
    public VariantUpdateActions $actions;

    #[Required]
    public int $version;
}
