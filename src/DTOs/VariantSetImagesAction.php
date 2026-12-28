<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ImageArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantSetImagesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ImageArray $images;

    public bool $staged;
}
