<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\AnonymousCartSignInMode;
use \SDKRuntime\Models\DTO;

final class MergeCartDraft extends DTO
{
    public CartResourceIdentifier $anonymousCart;

    public string $anonymousId;

    public AnonymousCartSignInMode $mergeMode;

    public bool $updateProductData;
}
