<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\{VariantBulkUpdateFailResult, VariantBulkUpdateSuccessResult};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class VariantBulkUpdateResponseResults extends TypedCollection
{
    #[Discriminator('status', ['Fail' => VariantBulkUpdateFailResult::class, 'Success' => VariantBulkUpdateSuccessResult::class])]
    protected VariantBulkUpdateFailResult|VariantBulkUpdateSuccessResult $type;
}
