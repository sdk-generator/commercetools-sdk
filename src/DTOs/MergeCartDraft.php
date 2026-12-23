<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\MergeMode;
use \SDKRuntime\Models\DTO;

final class MergeCartDraft extends DTO
{
    public CartResourceIdentifier $anonymousCart;

    public string $anonymousId;

    public MergeMode $mergeMode;

    public bool $updateProductData;
}
