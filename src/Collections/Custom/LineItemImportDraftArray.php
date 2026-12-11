<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Custom;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Custom\LineItemImportDraft> */
final class LineItemImportDraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Custom\LineItemImportDraft::class;
}
