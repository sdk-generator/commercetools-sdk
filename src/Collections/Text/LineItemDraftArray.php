<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Text;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Text\LineItemDraft> */
final class LineItemDraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Text\LineItemDraft::class;
}
