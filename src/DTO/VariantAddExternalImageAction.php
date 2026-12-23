<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantAddExternalImageAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public Image $image;

    public bool $staged;
}
