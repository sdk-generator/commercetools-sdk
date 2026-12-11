<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Field;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Field\Definition> */
final class DefinitionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Field\Definition::class;
}
