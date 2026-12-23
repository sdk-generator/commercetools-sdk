<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\VariantSetImagesActionImages;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantSetImagesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public VariantSetImagesActionImages $images;

    public bool $staged;
}
