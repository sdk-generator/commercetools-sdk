<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{VariantBulkUpdateActions, VariantBulkUpdateItems};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class VariantBulkUpdate extends DTO
{
    #[Required, Items(max: 1)]
    public VariantBulkUpdateActions $actions;

    #[Required, Items(max: 1000)]
    public VariantBulkUpdateItems $items;
}
