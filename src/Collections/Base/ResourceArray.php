<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Base;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Base\Resource> */
final class ResourceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Base\Resource::class;
}
