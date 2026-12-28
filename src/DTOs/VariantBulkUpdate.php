<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\VariantBulkUpdateItemArray;
use \CommercetoolsSDK\Collections\VariantBulkUpdate\Actions;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class VariantBulkUpdate extends DTO
{
    #[Required, Length(max: 1)]
    public Actions $actions;

    #[Required, Length(max: 1000)]
    public VariantBulkUpdateItemArray $items;
}
