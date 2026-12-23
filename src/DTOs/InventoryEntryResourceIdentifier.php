<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ReferenceTypeId;
use \SDKRuntime\Models\DTO;

final class InventoryEntryResourceIdentifier extends DTO
{
    public string $id;

    public string $key;

    public ReferenceTypeId $typeId;
}
