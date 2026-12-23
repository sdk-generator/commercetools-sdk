<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class VariantBulkUpdateItem extends DTO
{
    public string $id;

    public string $key;

    public int $version;
}
