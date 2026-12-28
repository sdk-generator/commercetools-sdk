<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductDeletedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public ProductProjection $currentProjection;

    #[Required]
    public Strings $removedImageUrls;
}
