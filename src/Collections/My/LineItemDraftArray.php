<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\My;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\My\LineItemDraft> */
final class LineItemDraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\My\LineItemDraft::class;
}
