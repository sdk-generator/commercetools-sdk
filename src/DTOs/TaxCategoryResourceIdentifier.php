<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ReferenceTypeId;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class TaxCategoryResourceIdentifier extends DTO
{
    public string $id;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public ReferenceTypeId $typeId;
}
