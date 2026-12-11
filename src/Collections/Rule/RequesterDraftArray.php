<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Rule;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Rule\RequesterDraft> */
final class RequesterDraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Rule\RequesterDraft::class;
}
