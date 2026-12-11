<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Store;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Store\KeyReference> */
final class KeyReferenceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Store\KeyReference::class;
}
