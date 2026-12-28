<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CustomObject extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    #[Required, Pattern('^[-_~.a-zA-Z0-9]+$')]
    public string $container;

    public CreatedBy $createdBy;

    #[Required, Pattern('^[-_~.a-zA-Z0-9]+$'), Length(min: 1, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    #[Required, NullableField]
    public mixed $value;
}
