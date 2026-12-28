<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{FieldDefinitionArray, LocalizedString};
use \CommercetoolsSDK\Collections\TypeDraft\ResourceTypeIds;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class TypeDraft extends DTO
{
    public LocalizedString $description;

    public FieldDefinitionArray $fieldDefinitions;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public LocalizedString $name;

    #[Required]
    public ResourceTypeIds $resourceTypeIds;
}
