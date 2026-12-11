<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\LineItem;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\LineItem\ImportDraft> */
final class ImportDraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\LineItem\ImportDraft::class;
}
