<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Parcel;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Parcel\Draft> */
final class DraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Parcel\Draft::class;
}
