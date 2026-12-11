<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\ReturnInfoDraft> */
final class ReturnInfoDraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ReturnInfoDraft::class;
}
