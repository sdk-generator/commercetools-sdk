<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\ShippingDraft> */
final class ShippingDraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ShippingDraft::class;
}
