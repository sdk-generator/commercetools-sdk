<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{FieldDefinitionArray, LocalizedString};
use \CommercetoolsSDK\Collections\Type\ResourceTypeIds;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Type extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    public CreatedBy $createdBy;

    public LocalizedString $description;

    #[Required]
    public FieldDefinitionArray $fieldDefinitions;

    #[Required, Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public LocalizedString $name;

    #[Required]
    public ResourceTypeIds $resourceTypeIds;
}
