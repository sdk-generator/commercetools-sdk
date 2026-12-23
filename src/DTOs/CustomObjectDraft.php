<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CustomObjectDraft extends DTO
{
    #[Required, Pattern('^[-_~.a-zA-Z0-9]+$')]
    public string $container;

    #[Required, Pattern('^[-_~.a-zA-Z0-9]+$'), Length(min: 1, max: 256)]
    public string $key;

    #[Required, NullableField]
    public mixed $value;

    public int $version;
}
