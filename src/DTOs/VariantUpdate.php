<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\VariantUpdate\Actions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantUpdate extends DTO
{
    #[Required]
    public Actions $actions;

    #[Required]
    public int $version;
}
