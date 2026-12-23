<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CategorySlugChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public LocalizedString $oldSlug;

    #[Required]
    public LocalizedString $slug;
}
